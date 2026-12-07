// node --test scripts/upload-moving-release.test.mjs — offline: gh and sleep are fakes, zips are made-up bytes.
import { test } from "node:test";
import assert from "node:assert/strict";
import { mkdtempSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { planUpload, listAssets, uploadMovingRelease } from "./upload-moving-release.mjs";
import { sha256 } from "./release-themes.mjs";

const local = (name, body) => ({ name, sha256: sha256(Buffer.from(body)), size: Buffer.byteLength(body) });
const asset = (f, over = {}) => ({ name: f.name, size: f.size, digest: `sha256:${f.sha256}`, ...over });
const ok = (stdout = "") => ({ code: 0, stdout, stderr: "" });
const fail = (stderr) => ({ code: 1, stdout: "", stderr });
const noSleep = async () => {};

test("plan: unchanged zips are skipped, releases.json is always uploaded", () => {
  const a = local("a.zip", "aaa"), b = local("b.zip", "bbb"), j = local("releases.json", "{}");
  assert.deepEqual(planUpload([j, a, b], [asset(a), asset(b), asset(j)]), ["releases.json"]);
});

test("plan: changed bytes, different size, missing and digest-less assets are uploaded; releases.json last", () => {
  const a = local("a.zip", "aaa"), b = local("b.zip", "bbb"), c = local("c.zip", "ccc"), d = local("d.zip", "ddd"), e = local("e.zip", "eee");
  const j = local("releases.json", "{}");
  const assets = [
    asset(a, { digest: `sha256:${"0".repeat(64)}` }), // same size, other bytes
    asset(b, { size: 99 }),                           // other size
    asset(d, { digest: null }),                       // unknown digest
    asset(e),                                         // unchanged
  ];
  assert.deepEqual(planUpload([j, a, b, c, d, e], assets), ["a.zip", "b.zip", "c.zip", "d.zip", "releases.json"]);
});

test("plan: a missing digest key counts as unknown; releases.json is planned even if not listed locally", () => {
  const a = local("a.zip", "aaa");
  assert.deepEqual(planUpload([a], [{ name: "a.zip", size: a.size }]), ["a.zip", "releases.json"]);
});

/** A fake gh over a release with `assets`, paginated by `pageSize`; records every call; `script` may force a result. */
function fakeGh({ assets = [], pageSize = 100, script = () => undefined } = {}) {
  const calls = [];
  const gh = (args) => {
    calls.push(args);
    const forced = script(args, calls.length);
    if (forced) return forced;
    const line = args.join(" ");
    if (line === "api repos/o/r/releases/tags/themes --jq .id") return ok("42\n");
    if (args[0] === "api" && args.some((x) => x === "repos/o/r/releases/42/assets?per_page=100")) {
      const pages = [];
      for (let i = 0; i < assets.length; i += pageSize) pages.push(assets.slice(i, i + pageSize));
      if (!pages.length) pages.push([]);
      return ok(args.includes("--slurp") ? JSON.stringify(pages) : pages.map((p) => JSON.stringify(p)).join(""));
    }
    if (args[0] === "release" && args[1] === "upload") return ok();
    return fail(`unexpected gh call: ${line}`);
  };
  return { gh, calls };
}
const uploads = (calls) => calls.filter((a) => a[0] === "release");
const isUpload = (name) => (a) => a[0] === "release" && a[3].endsWith(name);

function dist(files) {
  const d = mkdtempSync(join(tmpdir(), "umr-"));
  for (const [n, body] of Object.entries(files)) writeFileSync(join(d, n), body);
  return d;
}
const run = async (d, gh, extra = {}) => {
  const sleeps = [], logs = [];
  const r = await uploadMovingRelease({ dist: d, repo: "o/r", gh, sleep: async (ms) => { sleeps.push(ms); }, log: (m) => logs.push(m), ...extra });
  return { r, sleeps, logs };
};

test("listing merges several pages (--slurp or concatenated arrays)", async () => {
  const many = Array.from({ length: 250 }, (_, i) => ({ name: `t${i}.zip`, size: 1, digest: "sha256:aa" }));
  for (const slurp of [true, false]) {
    const { gh } = fakeGh({ assets: many, pageSize: 100 });
    const wrapped = slurp ? gh : (args) => gh(args.filter((x) => x !== "--slurp"));
    assert.equal((await listAssets({ repo: "o/r", gh: wrapped, sleep: noSleep })).length, 250);
  }
});

test("listing uses the per-release assets endpoint, paginated (the release's own assets are not)", async () => {
  const { gh, calls } = fakeGh();
  await listAssets({ repo: "o/r", gh, sleep: noSleep });
  assert.ok(calls.some((a) => a.includes("--paginate") && a.includes("repos/o/r/releases/42/assets?per_page=100")));
});

test("listing failure throws after retries; it is never read as 'no assets'", async () => {
  const { gh } = fakeGh({ script: (a) => (a[0] === "api" ? fail("HTTP 500 server error") : undefined) });
  await assert.rejects(listAssets({ repo: "o/r", gh, sleep: noSleep }), /HTTP 500/);
  const { gh: gh2, calls } = fakeGh({ script: (a) => (a[0] === "api" ? fail("HTTP 404 Not Found") : undefined) });
  await assert.rejects(listAssets({ repo: "o/r", gh: gh2, sleep: noSleep }), /HTTP 404/);
  assert.equal(calls.length, 1);
});

test("uploads only what changed, one file per call, releases.json last, pause between uploads", async () => {
  const a = local("a.zip", "aaa"), b = local("b.zip", "bbb");
  const d = dist({ "a.zip": "aaa", "b.zip": "bbb", "c.zip": "ccc", "releases.json": "{}" });
  try {
    const { gh, calls } = fakeGh({ assets: [asset(a), asset(b, { digest: "sha256:ff" })] }); // a same, b changed, c missing
    const { r, sleeps, logs } = await run(d, gh, { pauseMs: 1000 });
    assert.deepEqual(uploads(calls), [
      ["release", "upload", "themes", join(d, "b.zip"), "--clobber"],
      ["release", "upload", "themes", join(d, "c.zip"), "--clobber"],
      ["release", "upload", "themes", join(d, "releases.json"), "--clobber"],
    ]);
    assert.deepEqual(sleeps, [1000, 1000]);
    assert.deepEqual(r, { uploaded: ["b.zip", "c.zip", "releases.json"], skipped: ["a.zip"] });
    assert.ok(logs.some((l) => /skipped 1/.test(l) && /a\.zip/.test(l)));
    assert.ok(logs.some((l) => /uploaded 3/.test(l)));
  } finally { rmSync(d, { recursive: true }); }
});

test("zero changed zips still uploads releases.json (and does not pause)", async () => {
  const a = local("a.zip", "aaa");
  const d = dist({ "a.zip": "aaa", "releases.json": "{}" });
  try {
    const { gh, calls } = fakeGh({ assets: [asset(a)] });
    const { r, sleeps } = await run(d, gh);
    assert.equal(uploads(calls).length, 1);
    assert.equal(uploads(calls)[0][3], join(d, "releases.json"));
    assert.deepEqual(r.uploaded, ["releases.json"]);
    assert.deepEqual(sleeps, []);
  } finally { rmSync(d, { recursive: true }); }
});

test("a secondary rate limit is retried with growing delays, then succeeds", async () => {
  const d = dist({ "a.zip": "aaa", "releases.json": "{}" });
  try {
    let n = 0;
    const { gh, calls } = fakeGh({ script: (a) => (isUpload("a.zip")(a) && ++n <= 2 ? fail("HTTP 403: You have exceeded a secondary rate limit") : undefined) });
    const { r, sleeps } = await run(d, gh, { pauseMs: 1000 });
    assert.deepEqual(r.uploaded, ["a.zip", "releases.json"]);
    assert.deepEqual(sleeps, [5000, 15000, 1000]); // two backoffs, then the pause before releases.json
    assert.equal(calls.filter(isUpload("a.zip")).length, 3);
  } finally { rmSync(d, { recursive: true }); }
});

test("a non-retryable error throws at once, without retrying or uploading releases.json", async () => {
  const d = dist({ "a.zip": "aaa", "releases.json": "{}" });
  try {
    const { gh, calls } = fakeGh({ script: (a) => (a[0] === "release" ? fail("HTTP 422: Validation Failed") : undefined) });
    const sleeps = [];
    await assert.rejects(
      uploadMovingRelease({ dist: d, repo: "o/r", gh, sleep: async (ms) => { sleeps.push(ms); }, log: () => {} }),
      /a\.zip[\s\S]*Validation Failed/,
    );
    assert.equal(uploads(calls).length, 1);
    assert.deepEqual(sleeps, []);
  } finally { rmSync(d, { recursive: true }); }
});

test("retries are exhausted after 5 attempts: throws with the file name and stderr; releases.json is not uploaded", async () => {
  const d = dist({ "a.zip": "aaa", "releases.json": "{}" });
  try {
    const { gh, calls } = fakeGh({ script: (a) => (a[0] === "release" ? fail("HTTP 403: exceeded a secondary rate limit") : undefined) });
    const sleeps = [];
    await assert.rejects(
      uploadMovingRelease({ dist: d, repo: "o/r", gh, sleep: async (ms) => { sleeps.push(ms); }, log: () => {} }),
      /a\.zip[\s\S]*secondary rate limit/,
    );
    assert.equal(uploads(calls).length, 5);
    assert.deepEqual(sleeps, [5000, 15000, 45000, 90000]);
    assert.ok(!calls.some(isUpload("releases.json")));
  } finally { rmSync(d, { recursive: true }); }
});
