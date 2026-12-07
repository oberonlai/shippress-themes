#!/usr/bin/env node
// Selective upload to the moving "themes" release. Node 18+, no dependencies; talks to GitHub only through the gh CLI.
//   node scripts/upload-moving-release.mjs --dist dist   # uploads the zips that changed, then dist/releases.json
// Re-uploading every zip (~380 files, ~2.4 GB) on each push to main trips GitHub's secondary rate limit (#984), so a zip
// is uploaded only when the release lacks it, its size differs, its sha256 digest differs, or the asset has no digest.
// releases.json carries the commit, so it is always uploaded, and last: it never points at a zip that is not there yet.
// Uploads go one file per call with a short pause, and rate-limit / transient failures are retried with backoff.
import { spawnSync } from "node:child_process";
import { readdirSync, readFileSync } from "node:fs";
import { join } from "node:path";
import { fileURLToPath } from "node:url";
import { sha256 } from "./release-themes.mjs";

const MANIFEST = "releases.json";
const TAG = "themes";
const BACKOFF_MS = [5000, 15000, 45000, 90000]; // 5 attempts
const RETRYABLE = /secondary rate limit|HTTP 403|HTTP 429|rate limit|HTTP 5\d\d|timeout|ECONNRESET/i;
const realSleep = (ms) => new Promise((r) => setTimeout(r, ms));

/** gh runner: {code, stdout, stderr}. */
const ghCli = (args) => {
  const r = spawnSync("gh", args, { encoding: "utf8", maxBuffer: 256 * 1024 * 1024 });
  if (r.error) throw r.error;
  return { code: r.status, stdout: r.stdout, stderr: r.stderr };
};

/** The names to upload: zips missing from the release or whose size/digest differ (no digest = unknown = upload), then
 *  releases.json, always and last. localFiles: [{name, sha256, size}]; assets: [{name, size, digest: "sha256:<hex>"}]. */
export function planUpload(localFiles, assets) {
  const have = new Map(assets.map((a) => [a.name, a]));
  const changed = localFiles.filter((f) => f.name !== MANIFEST).filter((f) => {
    const a = have.get(f.name);
    return !a || a.size !== f.size || !a.digest || a.digest !== `sha256:${f.sha256}`;
  }).map((f) => f.name);
  return [...changed, MANIFEST];
}

/** Run gh, retrying with exponential backoff on rate-limit / transient errors; anything else throws at once. */
async function ghRetry(gh, sleep, args, what) {
  for (let attempt = 0; ; attempt++) {
    const r = gh(args);
    if (r.code === 0) return r.stdout;
    const err = (r.stderr || "").trim();
    if (!RETRYABLE.test(err)) throw new Error(`${what}: ${err || `gh exited ${r.code}`}`);
    if (attempt >= BACKOFF_MS.length) throw new Error(`${what}: still failing after ${attempt + 1} attempts: ${err}`);
    await sleep(BACKOFF_MS[attempt]);
  }
}

/** Every JSON array in gh's output: --slurp gives [[...],[...]], plain --paginate prints [...][...] back to back. */
function parseArrays(text) {
  const s = text.trim();
  if (!s) return [];
  try {
    const v = JSON.parse(s);
    return Array.isArray(v) ? v.flat() : [];
  } catch {
    const out = [];
    let depth = 0, start = 0, inStr = false, esc = false;
    for (let i = 0; i < s.length; i++) {
      const c = s[i];
      if (inStr) { if (esc) esc = false; else if (c === "\\") esc = true; else if (c === '"') inStr = false; continue; }
      if (c === '"') inStr = true;
      else if (c === "[") { if (depth++ === 0) start = i; }
      else if (c === "]" && --depth === 0) out.push(...JSON.parse(s.slice(start, i + 1)));
    }
    if (depth !== 0) throw new Error("could not parse the asset list from gh");
    return out;
  }
}

/** All assets of the moving release. (The release object's own `assets` is not paginated, so use the assets endpoint.) */
export async function listAssets({ repo, gh = ghCli, sleep = realSleep }) {
  const id = (await ghRetry(gh, sleep, ["api", `repos/${repo}/releases/tags/${TAG}`, "--jq", ".id"], "release lookup")).trim();
  if (!/^\d+$/.test(id)) throw new Error(`release lookup: unexpected release id ${JSON.stringify(id)}`);
  const out = await ghRetry(gh, sleep, ["api", "--paginate", "--slurp", `repos/${repo}/releases/${id}/assets?per_page=100`], "asset listing");
  return parseArrays(out);
}

/** Upload what changed, then releases.json. Returns {uploaded, skipped}. */
export async function uploadMovingRelease({ dist, repo = process.env.GH_REPO, gh = ghCli, sleep = realSleep, pauseMs = 1000, log = console.log }) {
  if (!repo) throw new Error("GH_REPO is not set (owner/name)");
  const names = readdirSync(dist).filter((n) => n.endsWith(".zip")).sort();
  const manifestPath = join(dist, MANIFEST);
  readFileSync(manifestPath); // fail early when it is missing
  const localFiles = names.map((name) => {
    const buf = readFileSync(join(dist, name));
    return { name, sha256: sha256(buf), size: buf.length };
  });
  const assets = await listAssets({ repo, gh, sleep });
  const plan = planUpload(localFiles, assets);
  const skipped = names.filter((n) => !plan.includes(n));
  log(`skipped ${skipped.length} unchanged zip(s)${skipped.length ? `: ${skipped.join(", ")}` : ""}`);
  for (const [i, name] of plan.entries()) {
    if (i > 0) await sleep(pauseMs);
    await ghRetry(gh, sleep, ["release", "upload", TAG, join(dist, name), "--clobber"], `upload ${name}`);
    log(`uploaded ${name}`);
  }
  log(`uploaded ${plan.length} file(s): ${plan.join(", ")}`);
  return { uploaded: plan, skipped };
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const i = process.argv.indexOf("--dist");
  const dist = i > 0 ? process.argv[i + 1] : "dist";
  uploadMovingRelease({ dist }).catch((e) => { console.error(e.message); process.exit(1); });
}
