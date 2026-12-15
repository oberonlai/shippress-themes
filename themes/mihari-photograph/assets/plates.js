/* Mihari Photograph: hero plate crossfade. A gallery timer, not a scroll listener.
   Plates, captions and the timeline ticks .mp-tick--p0..p2 share one .is-active state. */
(function () {
	var root = document.querySelector('.mp-hero');
	if (!root) { return; }
	var plates = root.querySelectorAll('.mp-slide');
	if (plates.length < 2) { return; }
	var caps = root.querySelectorAll('.mp-cap');
	plates.forEach(function (p) { var im = p.querySelector('img'); if (im) { im.loading = 'eager'; } });
		var html = document.documentElement;
	var n = plates.length, cur = 0, timer = null;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var off = function () { return reduce || html.classList.contains('sp-no-motion'); };
	function show(i) {
		root.classList.add('mp-anim');
		cur = (i + n) % n;
		for (var k = 0; k < n; k++) {
			plates[k].classList.toggle('is-active', k === cur);
			if (caps[k]) { caps[k].classList.toggle('is-active', k === cur); }
		}
		for (var t = 0; t < n; t++) {
			var tk = root.querySelector('.mp-tick--p' + t);
			if (tk) { tk.classList.toggle('is-active', t === cur); }
		}
	}
	function start() { stop(); if (!off()) { timer = setInterval(function () { show(cur + 1); }, 6000); } }
	function stop() { if (timer) { clearInterval(timer); timer = null; } }
	root.querySelectorAll('.mp-chev').forEach(function (b) {
		b.addEventListener('click', function () { show(cur + (b.getAttribute('data-dir') === 'prev' ? -1 : 1)); start(); });
	});
	var frame = root.querySelector('.mp-plate');
	if (frame) {
		['mouseenter', 'focusin'].forEach(function (e) { frame.addEventListener(e, stop); });
		['mouseleave', 'focusout'].forEach(function (e) { frame.addEventListener(e, start); });
	}
	start();
})();
