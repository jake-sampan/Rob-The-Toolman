// The ladder that sets itself up for each job (home, contact and ladder pages), the photo hotspots, the product photos, the contents ladder, and the sticky header.
(() => {
	const header = document.querySelector('.site-header');
	const shrink = () => header.classList.toggle('scrolled', scrollY > 20);
	addEventListener('scroll', shrink, { passive: true });
	shrink();
	const hero = document.querySelector('.hero');
	if (hero) scene(hero);
	parts();
	photos();
	rungs();

	function scene(hero) {
		const svg = hero.querySelector('.scene');
		const stage = hero.querySelector('.stage');
		const tag = hero.querySelector('.reading');
		const dim = svg.querySelector('.dim');
		const layer = svg.querySelector('.ladder');

		// Poses in centimetres, worked out from one ladder's folded length, A-frame height and extended length.
		// x,y: hinge. a,b: leg angles in degrees (90 is straight up). s: length of one ladder section.
		// la,lb: leg lengths. ox: how far the outer legs have slid off. brace, plank: 0 or 1.
		// dim: [x1, y1, x2, y2]. view: camera box.
		const pose = (job, input) => {
			const [s, h, e] = input.dataset.size.split(',').map(Number);
			const flat = { a: 256, b: 284, s, la: s, lb: s, ox: 0, brace: 0, plank: 0 };
			if (job === 'light') return { ...flat, x: 215, y: -h * 0.97, la: h, lb: h, dim: [125, 0, 125, -h], view: [30, -290, 480, 330] };
			if (job === 'ceiling') {
				const y = -270 - s * 0.97;
				return { ...flat, x: 115, y, ox: 290, plank: 1, dim: [262, -270, 262, y + 48], view: [0, -545, 540, 320] };
			}
			if (job === 'gutters') {
				const l = e / 2, run = l * 0.259, x = -42 - run, y = -l * 0.966;
				return { ...flat, x, y, a: 255, b: 435, la: l, lb: l, brace: Number(input.dataset.brace), dim: [x - run - 72, 0, x + run - 72, 2 * y], view: [-360, -640, 640, 690] };
			}
			if (job === 'stairs') {
				// Left foot on the tread at 36 cm, right foot on the one at 108 cm.
				const la = s + 75, lb = s + 9, y = -36 - la * 0.972;
				return { ...flat, x: 540 + la * 0.233, y, a: 256.5, b: 360 - Math.asin((-108 - y) / lb) * 180 / Math.PI, la, lb, dim: [600, -310, 600, -310], view: [430, -350, 430, 390] };
			}
			return { ...flat, x: -282, y: -112, a: 181.5, b: 178.5, dim: [-282 - s, -178, -282, -178], view: [-700, -260, 520, 300] };
		};
		const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
		const el = (name, cls, parent) => {
			const n = document.createElementNS('http://www.w3.org/2000/svg', name);
			if (cls) n.setAttribute('class', cls);
			parent.append(n);
			return n;
		};

		// Two inner and two outer sections, each drawn as an outline pass then a metal pass.
		const plank = el('path', 'plank', layer);
		const brace = el('path', 'brace', layer);
		const sections = ['outer', 'outer', 'inner', 'inner'].map((kind) => {
			const g = el('g', kind, layer);
			return { line: el('path', 'outline', g), metal: el('path', 'metal', g), foot: kind === 'outer' ? el('path', 'foot', g) : null };
		});
		const farKnob = el('circle', 'knob', layer);
		farKnob.setAttribute('r', 6);
		layer.prepend(farKnob);
		const joint = el('circle', 'joint', layer);
		const knob = el('circle', 'knob', layer);
		knob.setAttribute('r', 9);
		joint.setAttribute('r', 7);

		const RUNGS = 5;
		const DX = 30, DY = -11; // the far rail, so rungs are visible
		const at = (ox, oy, deg, d) => [ox + Math.cos(deg * Math.PI / 180) * d, oy - Math.sin(deg * Math.PI / 180) * d];
		const f = (n) => n.toFixed(1);
		const section = (part, ox, oy, deg, from, to) => {
			const [x1, y1] = at(ox, oy, deg, from), [x2, y2] = at(ox, oy, deg, to);
			let d = `M${f(x1)} ${f(y1)}L${f(x2)} ${f(y2)}M${f(x1 + DX)} ${f(y1 + DY)}L${f(x2 + DX)} ${f(y2 + DY)}`;
			for (let i = 0; i < RUNGS; i++) {
				const [x, y] = at(ox, oy, deg, from + (to - from) * (i + 0.5) / RUNGS);
				d += `M${f(x)} ${f(y)}l${DX} ${DY}`;
			}
			part.line.setAttribute('d', d);
			part.metal.setAttribute('d', d);
			if (part.foot) {
				const [fx, fy] = at(ox, oy, deg, to - 9);
				part.foot.setAttribute('d', `M${f(fx)} ${f(fy)}L${f(x2)} ${f(y2)}M${f(fx + DX)} ${f(fy + DY)}L${f(x2 + DX)} ${f(y2 + DY)}`);
			}
		};

		let now;
		const draw = (p) => {
			now = p;
			const ox = p.x + p.ox;
			section(sections[0], ox, p.y, p.a, p.la - p.s, p.la);
			section(sections[1], ox, p.y, p.b, p.lb - p.s, p.lb);
			section(sections[2], p.x, p.y, p.a, 0, p.s);
			section(sections[3], p.x, p.y, p.b, 0, p.s);
			knob.setAttribute('cx', p.x); knob.setAttribute('cy', p.y);
			farKnob.setAttribute('cx', p.x + DX); farKnob.setAttribute('cy', p.y + DY);
			joint.setAttribute('cx', ox); joint.setAttribute('cy', p.y);
			joint.style.opacity = p.ox > 5 ? 1 : 0;
			plank.setAttribute('d', `M${f(p.x - 34)} ${f(p.y + 43)}h${f((p.ox + 98) * p.plank)}`);
			plank.style.opacity = p.plank > 0.02 ? 1 : 0;
			const [bx, by] = at(p.x, p.y, p.b, 212);
			brace.setAttribute('d', `M${f(bx)} ${f(by)}L${f(bx + (-6 - bx) * p.brace)} ${f(by)}`);
			brace.style.opacity = p.brace > 0.02 ? 1 : 0;
			svg.setAttribute('viewBox', p.view.map(f).join(' '));
			const [x1, y1, x2, y2] = p.dim;
			dim.setAttribute('d', `M${f(x1)} ${f(y1)}L${f(x2)} ${f(y2)}`);
			// The label is HTML so it stays one readable size at every zoom.
			const m = svg.getScreenCTM(), box = stage.getBoundingClientRect();
			const lx = m.a * (x1 + x2) / 2 + m.e - box.left, ly = m.d * (y1 + y2) / 2 + m.f - box.top;
			const half = tag.offsetWidth / 2 + 10;
			tag.style.transform = `translate(${f(Math.min(Math.max(lx, half), box.width - half))}px, ${f(ly)}px) translate(-50%, -50%)`;
		};

		const mix = (a, b, t) => Array.isArray(a) ? a.map((v, i) => mix(v, b[i], t)) : a + (b - a) * t;
		let frame;
		const go = (job, instant) => {
			hero.dataset.job = job;
			const input = hero.querySelector(`input[value="${job}"]`);
			hero.querySelectorAll('.answer').forEach((n) => { n.hidden = n.dataset.job !== job; });
			const to = pose(job, input), from = now;
			cancelAnimationFrame(frame);
			hero.classList.remove('done');
			const finish = () => { tag.textContent = input.dataset.label; draw(to); hero.classList.add('done'); };
			if (instant || reduce || !from) return finish();
			const start = performance.now(), time = 1500;
			const step = (clock) => {
				const t = Math.min(Math.max((clock - start) / time, 0), 1);
				if (t === 1) return finish();
				const e = t < 0.5 ? 4 * t ** 3 : 1 - (-2 * t + 2) ** 3 / 2;
				const p = {};
				for (const k in to) p[k] = mix(from[k], to[k], e);
				// Fold up, travel, open out: at the halfway point the ladder is fully folded.
				const fold = Math.sin(Math.PI * e) ** 2;
				p.a = mix(p.a, 268.5, fold);
				p.b = mix(p.b, 271.5, fold);
				p.la = mix(p.la, p.s, fold);
				p.lb = mix(p.lb, p.s, fold);
				p.ox *= 1 - fold;
				p.brace = to.brace * Math.max(0, (t - 0.85) / 0.15);
				p.plank = to.plank * Math.max(0, (t - 0.85) / 0.15);
				draw(p);
				frame = requestAnimationFrame(step);
			};
			frame = requestAnimationFrame(step);
		};

		const first = hero.dataset.job;
		if (reduce) go(first, true);
		else {
			// Opening move, once the scene is on screen: out of the car and into the first job.
			draw(pose('car', hero.querySelector(`input[value="${first}"]`)));
			new IntersectionObserver((seen, io) => {
				if (!seen.some((n) => n.isIntersecting)) return;
				io.disconnect();
				setTimeout(() => { if (hero.dataset.job === first && !hero.classList.contains('done')) go(first); }, 500);
			}, { threshold: 0.4 }).observe(stage);
		}
		hero.addEventListener('change', (e) => { 
			if (e.target.name !== 'job') return;
			go(e.target.value);
			// On a phone the scene can sit below the fold: bring it up so the change is seen.
			if (innerWidth <= 900) stage.scrollIntoView({ block: 'nearest', behavior: reduce ? 'auto' : 'smooth' });
		});
		new ResizeObserver(() => draw(now)).observe(stage);
	}

	function parts() {
		const box = document.querySelector('.extras');
		if (!box) return;
		const pick = (key) => box.querySelectorAll('[data-part]').forEach((n) => n.classList.toggle('on', n.dataset.part === key));
		for (const type of ['pointerover', 'focusin', 'click']) {
			box.addEventListener(type, (e) => { const n = e.target.closest('[data-part]'); if (n) pick(n.dataset.part); });
		}
		box.addEventListener('click', (e) => {
			const dot = e.target.closest('.dot');
			if (dot) box.querySelector(`li[data-part="${dot.dataset.part}"]`).scrollIntoView({ block: 'nearest', behavior: 'smooth' });
		});
	}

	function photos() {
		const track = document.querySelector('.photos .track');
		const thumbs = [...document.querySelectorAll('.thumbs button')];
		if (!track || !thumbs.length) return;
		thumbs.forEach((n, i) => n.addEventListener('click', () => track.scrollTo({ left: i * track.clientWidth })));
		track.addEventListener('scroll', () => {
			const now = Math.round(track.scrollLeft / track.clientWidth);
			thumbs.forEach((n, i) => { if (i === now) n.setAttribute('aria-current', 'true'); else n.removeAttribute('aria-current'); });
		}, { passive: true });
	}

	// Contents ladder on long pages: the knob follows the section being read.
	function rungs() {
		const box = document.querySelector('.rungs details');
		if (!box) return;
		const list = box.querySelector('ol');
		const links = [...list.querySelectorAll('a')];
		const heads = links.map((a) => document.getElementById(a.hash.slice(1)));
		const wide = matchMedia('(min-width: 901px)');
		const mark = () => {
			let i = heads.findLastIndex((h) => h.getBoundingClientRect().top < 200);
			if (scrollY + innerHeight >= document.documentElement.scrollHeight - 4) i = heads.length - 1;
			links.forEach((a, n) => { if (n === i) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current'); });
			const li = links[Math.max(i, 0)].parentElement;
			list.style.setProperty('--knob', `${li.offsetTop + links[Math.max(i, 0)].offsetHeight / 2}px`);
		};
		const fit = () => { box.open = wide.matches; mark(); };
		wide.addEventListener('change', fit);
		box.addEventListener('toggle', mark);
		addEventListener('scroll', mark, { passive: true });
		addEventListener('resize', mark);
		list.addEventListener('click', (e) => { if (!wide.matches && e.target.closest('a')) box.open = false; });
		document.addEventListener('click', (e) => { if (!wide.matches && !box.contains(e.target)) box.open = false; });
		fit();
	}
})();
