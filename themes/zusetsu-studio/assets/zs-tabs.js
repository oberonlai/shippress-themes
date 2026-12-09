/* Zusetsu Studio: click-only stepper for the hero plate and the case stage tabs. No scroll listeners. */
(function () {
	var d = document, root = d.documentElement;
	root.classList.add('zs-js');
	function set(list, i) { list.forEach(function (el, k) { el.classList.toggle('is-on', k === i); if (el.hasAttribute('aria-selected')) { el.setAttribute('aria-selected', k === i ? 'true' : 'false'); } }); }
	function ready() {
		d.querySelectorAll('[data-zs-stage]').forEach(function (fig) {
			var slides = [].slice.call(fig.querySelectorAll('[data-zs-slide]')), n = 2, cur = 0;
			fig.querySelectorAll('[data-zs-step]').forEach(function (b) {
				b.addEventListener('click', function () {
					fig.classList.add('is-manual');
					cur = (cur + parseInt(b.getAttribute('data-zs-step'), 10) + n) % n;
					slides.forEach(function (el, k) { el.classList.toggle('is-on', k % n === cur); });
				});
			});
		});
		d.querySelectorAll('[data-zs-tabs]').forEach(function (box) {
			var tabs = [].slice.call(box.querySelectorAll('[role="tab"]')), panels = [].slice.call(box.querySelectorAll('[role="tabpanel"]')), cur = 0;
			function go(i) { cur = (i + tabs.length) % tabs.length; set(tabs, cur); set(panels, cur); }
			tabs.forEach(function (t, i) { t.addEventListener('click', function (e) { e.preventDefault(); go(i); }); });
			box.querySelectorAll('[data-zs-tabstep]').forEach(function (b) { b.addEventListener('click', function () { go(cur + parseInt(b.getAttribute('data-zs-tabstep'), 10)); }); });
		});
	}
	if (d.readyState === 'loading') { d.addEventListener('DOMContentLoaded', ready); } else { ready(); }
})();
