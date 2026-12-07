/* Nedan Partners: arrow buttons for the horizontal cell track. A click handler only (no scroll listener). */
(function (d) {
	d.addEventListener('click', function (e) {
		var b = e.target.closest && e.target.closest('.np-track__btn');
		if (!b) { return; }
		var box = b.closest('.np-trackbox'), tr = box && box.querySelector('.np-track'), c = tr && tr.querySelector('.np-cell');
		if (!c) { return; }
		var dir = parseInt(b.getAttribute('data-np-dir'), 10) || 1;
		tr.scrollBy({ left: dir * c.getBoundingClientRect().width, behavior: matchMedia('(prefers-reduced-motion:reduce)').matches ? 'auto' : 'smooth' });
	});
}(document));
