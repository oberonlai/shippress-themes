/* Ondo Partners: the hero strip of framed plan pages. Slides one frame sideways every 6 s (1000 ms) on a timer or a
   click; no scroll listener, no library. Without JS the viewport scrolls and snaps by swipe. */
(function (d, w) {
	var strip = d.querySelector('.on-strip');
	if (!strip) return;
	var vp = strip.querySelector('.on-strip__viewport'), track = strip.querySelector('.on-strip__track');
	if (!vp || !track) return;
	var frames = [].slice.call(track.children), n = frames.length;
	if (n < 2) return;
	var html = d.documentElement, root = strip.closest('.on-hero') || strip;
	var dots = [].slice.call(root.querySelectorAll('.on-pager__dot')), btn = root.querySelector('.on-pager__pause');
	var still = html.classList.contains('sp-no-motion') || (w.matchMedia && matchMedia('(prefers-reduced-motion:reduce)').matches);
	var idx = 0, timer = 0, playing = !still, hold = 0;

	vp.classList.add('is-slider');
	for (var c = 0; c < 3; c++) { // clones for the seamless loop (decorative)
		var k = frames[c % n].cloneNode(true);
		k.setAttribute('aria-hidden', 'true');
		k.classList.add('is-clone');
		[].forEach.call(k.querySelectorAll('img'), function (i) { i.setAttribute('alt', ''); });
		track.appendChild(k);
	}
	function step() { var a = track.children[0], b = track.children[1]; return b.offsetLeft - a.offsetLeft; }
	function put(i, anim) {
		track.style.transition = anim && !still ? 'transform 1000ms cubic-bezier(.45,.05,.55,.95)' : 'none';
		track.style.transform = 'translate3d(' + (-i * step()) + 'px,0,0)';
		dots.forEach(function (x, j) { var on = j === i % n; x.classList.toggle('is-on', on); x.setAttribute('aria-current', on ? 'true' : 'false'); });
	}
	function go(i, anim) { idx = i; put(idx, anim); }
	function next() { if (idx >= n) { go(0, false); void track.offsetWidth; } go(idx + 1, true); if (idx === n) setTimeout(function () { if (idx === n) go(0, false); }, 1050); }
	function tick() { if (playing && !hold && !d.hidden) next(); }
	function label() {
		if (!btn) return;
		btn.setAttribute('aria-pressed', playing ? 'false' : 'true');
		btn.setAttribute('aria-label', btn.getAttribute(playing ? 'data-pause' : 'data-play'));
		btn.classList.toggle('is-paused', !playing);
	}
	dots.forEach(function (x, j) { x.addEventListener('click', function () { go(j, true); }); });
	if (btn) btn.addEventListener('click', function () { playing = !playing; label(); });
	strip.addEventListener('mouseenter', function () { hold = 1; });
	strip.addEventListener('mouseleave', function () { hold = 0; });
	strip.addEventListener('focusin', function () { hold = 1; });
	strip.addEventListener('focusout', function () { hold = 0; });
	root.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowRight') go(Math.min(idx + 1, n - 1), true);
		if (e.key === 'ArrowLeft') go(Math.max(idx - 1, 0), true);
	});
	w.addEventListener('resize', function () { put(idx % n, false); });
	timer = setInterval(tick, 6000);
	label();
	put(0, false);
})(document, window);
