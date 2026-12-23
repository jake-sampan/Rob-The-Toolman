// Moves the hero ladder between its shapes, scaled against the metre rule.
(() => {
	const form = document.querySelector('.picker');
	const stage = document.querySelector('.stage');
	if (!form || !stage) return;
	const reading = stage.querySelector('.reading');
	const show = () => {
		const size = form.elements.size.length ? [...form.elements.size].find((r) => r.checked) : form.elements.size;
		const shape = form.elements.shape.value;
		const metres = size.dataset[shape];
		stage.style.setProperty('--m', metres);
		stage.querySelectorAll('img').forEach((i) => i.classList.toggle('on', i.dataset.shape === shape));
		reading.textContent = shape === 'trestle' ? 'Plank up to 1.5 m' : `${metres} m`;
		form.querySelector('.need').hidden = shape !== 'trestle';
		document.querySelectorAll('.hero-buy').forEach((b) => { b.hidden = b.dataset.size !== size.value; });
	};
	let timers = [];
	form.addEventListener('change', () => { timers.forEach(clearTimeout); show(); });
	if (matchMedia('(prefers-reduced-motion: reduce)').matches) return show();
	// Opening move: folded, A-frame, full extension. Any click cancels it.
	const set = (v) => { form.elements.shape.value = v; show(); };
	reading.setAttribute('aria-live', 'off');
	set('folded');
	timers = [setTimeout(set, 900, 'aframe'), setTimeout(set, 1900, 'extended')];
	form.addEventListener('change', () => reading.setAttribute('aria-live', 'polite'), { once: true, capture: true });
})();
