/**
 * John Tugare — interaction layer.
 * Zero dependencies. Everything is progressive enhancement: the HTML is complete and
 * readable without JavaScript (important for search engines and AI crawlers).
 */

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(pointer: fine)').matches;
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

/* ------------------------------------------------------------ header */
function initHeader() {
    const header = $('[data-header]');
    const progress = $('[data-scroll-progress]');
    if (!header) return;

    let lastY = window.scrollY;
    let ticking = false;

    const update = () => {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        header.classList.toggle('is-scrolled', y > 24);

        const menuOpen = document.body.classList.contains('menu-open');
        if (!menuOpen && y > 420 && y > lastY + 4) header.classList.add('is-hidden');
        else if (y < lastY - 4 || y < 420) header.classList.remove('is-hidden');

        if (progress) progress.style.setProperty('--progress', max > 0 ? (y / max).toFixed(4) : 0);
        lastY = y;
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(update);
            ticking = true;
        }
    }, { passive: true });

    update();
}

/* ------------------------------------------------------- mobile menu */
function initMobileMenu() {
    const toggle = $('[data-menu-toggle]');
    const menu = $('[data-mobile-menu]');
    if (!toggle || !menu) return;

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('menu-open', open);
        document.body.style.overflow = open ? 'hidden' : '';

        if (open) {
            menu.hidden = false;
            requestAnimationFrame(() => menu.classList.add('is-open'));
        } else {
            menu.classList.remove('is-open');
            setTimeout(() => {
                if (toggle.getAttribute('aria-expanded') === 'false') menu.hidden = true;
            }, 420);
        }
    };

    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
}

/* ---------------------------------------------------- scroll reveals */
function initReveals() {
    const items = $$('[data-reveal], [data-inview]');
    if (!items.length) return;

    if (!('IntersectionObserver' in window) || reduceMotion) {
        items.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    items.forEach((item) => observer.observe(item));
}

/* ---------------------------------------------------------- counters */
function initCounters() {
    const counters = $$('[data-count]');
    if (!counters.length) return;

    const easeOutExpo = (t) => (t === 1 ? 1 : 1 - 2 ** (-10 * t));

    const run = (el) => {
        const target = Number(el.dataset.count);
        const duration = Number(el.dataset.duration || 2000);
        if (reduceMotion) {
            el.textContent = target.toLocaleString();
            return;
        }
        const start = performance.now();
        const tick = (now) => {
            const t = Math.min((now - start) / duration, 1);
            el.textContent = Math.round(target * easeOutExpo(t)).toLocaleString();
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                run(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.6 });

    counters.forEach((counter) => {
        counter.textContent = '0';
        observer.observe(counter);
    });
}

/* --------------------------------------------- neural network canvas */
function initNeuralCanvas() {
    const canvas = $('[data-neural]');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const pointer = { x: -9999, y: -9999 };
    let width = 0;
    let height = 0;
    let nodes = [];
    let frame = null;
    let visible = true;

    const palette = ['241,196,15', '134,181,86', '255,255,255'];

    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const rect = canvas.getBoundingClientRect();
        width = rect.width;
        height = rect.height;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const count = Math.round(Math.min(90, Math.max(28, (width * height) / 16000)));
        nodes = Array.from({ length: count }, (_, i) => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.32,
            vy: (Math.random() - 0.5) * 0.32,
            r: Math.random() * 1.6 + 0.6,
            c: palette[i % 4 === 0 ? 1 : i % 3 === 0 ? 0 : 2],
        }));
    };

    const draw = () => {
        ctx.clearRect(0, 0, width, height);
        const linkDist = Math.min(150, width / 7);

        for (let i = 0; i < nodes.length; i++) {
            const a = nodes[i];
            if (!reduceMotion) {
                a.x += a.vx;
                a.y += a.vy;
                if (a.x < -20) a.x = width + 20;
                if (a.x > width + 20) a.x = -20;
                if (a.y < -20) a.y = height + 20;
                if (a.y > height + 20) a.y = -20;

                const dx = pointer.x - a.x;
                const dy = pointer.y - a.y;
                const dist = Math.hypot(dx, dy);
                if (dist < 180) {
                    a.x += dx * 0.004;
                    a.y += dy * 0.004;
                }
            }

            for (let j = i + 1; j < nodes.length; j++) {
                const b = nodes[j];
                const d = Math.hypot(a.x - b.x, a.y - b.y);
                if (d < linkDist) {
                    const alpha = (1 - d / linkDist) * 0.22;
                    ctx.strokeStyle = `rgba(${a.c === '255,255,255' ? '160,166,200' : a.c},${alpha})`;
                    ctx.lineWidth = 0.7;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();
                }
            }

            ctx.fillStyle = `rgba(${a.c},${a.c === '255,255,255' ? 0.5 : 0.9})`;
            ctx.beginPath();
            ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
            ctx.fill();
        }

        if (!reduceMotion && visible) frame = requestAnimationFrame(draw);
    };

    const start = () => {
        if (frame) cancelAnimationFrame(frame);
        frame = requestAnimationFrame(draw);
    };

    resize();
    start();

    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            resize();
            start();
        }, 150);
    });

    canvas.parentElement.addEventListener('pointermove', (event) => {
        const rect = canvas.getBoundingClientRect();
        pointer.x = event.clientX - rect.left;
        pointer.y = event.clientY - rect.top;
    }, { passive: true });
    canvas.parentElement.addEventListener('pointerleave', () => {
        pointer.x = -9999;
        pointer.y = -9999;
    });

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting && !document.hidden;
        if (visible) start();
    }).observe(canvas);

    document.addEventListener('visibilitychange', () => {
        visible = !document.hidden;
        if (visible) start();
    });
}

/* ------------------------------------------------ pointer effects */
function initSpotlight() {
    if (!finePointer) return;
    document.addEventListener('pointermove', (event) => {
        const card = event.target.closest?.('[data-spotlight]');
        if (!card) return;
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
        card.style.setProperty('--my', `${event.clientY - rect.top}px`);
    }, { passive: true });
}

function initMagnetic() {
    if (!finePointer || reduceMotion) return;
    $$('[data-magnetic]').forEach((el) => {
        const strength = Number(el.dataset.magnetic || 0.25);
        el.addEventListener('pointermove', (event) => {
            const rect = el.getBoundingClientRect();
            const x = event.clientX - rect.left - rect.width / 2;
            const y = event.clientY - rect.top - rect.height / 2;
            el.style.transform = `translate3d(${x * strength}px, ${y * strength}px, 0)`;
        });
        el.addEventListener('pointerleave', () => {
            el.style.transform = '';
        });
    });
}

function initTilt() {
    if (!finePointer || reduceMotion) return;
    $$('[data-tilt]').forEach((el) => {
        const target = $('[data-tilt-target]', el) || el;
        const max = Number(el.dataset.tilt || 8);
        let frame = null;
        el.addEventListener('pointermove', (event) => {
            const rect = el.getBoundingClientRect();
            const px = (event.clientX - rect.left) / rect.width - 0.5;
            const py = (event.clientY - rect.top) / rect.height - 0.5;
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                target.style.transform = `perspective(900px) rotateY(${px * max}deg) rotateX(${-py * max}deg)`;
                $$('[data-depth]', el).forEach((layer) => {
                    const depth = Number(layer.dataset.depth);
                    layer.style.translate = `${px * depth}px ${py * depth}px`;
                });
            });
        });
        el.addEventListener('pointerleave', () => {
            cancelAnimationFrame(frame);
            target.style.transform = '';
            $$('[data-depth]', el).forEach((layer) => {
                layer.style.translate = '';
            });
        });
    });
}

/* ------------------------------------------------ facets (shards) */
/* Shard clusters drift with the pointer: each [data-facets] element gets --fx/--fy in -1…1 and
   every shard moves by its own depth (--d), so the clusters feel layered in space. */
function initFacets() {
    const fields = $$('[data-facets]');
    if (!fields.length || reduceMotion || !finePointer) return;

    let frame = null;
    let x = 0;
    let y = 0;
    const apply = () => {
        frame = null;
        fields.forEach((field) => {
            field.style.setProperty('--fx', x.toFixed(3));
            field.style.setProperty('--fy', y.toFixed(3));
        });
    };

    window.addEventListener('pointermove', (event) => {
        x = (event.clientX / window.innerWidth) * 2 - 1;
        y = (event.clientY / window.innerHeight) * 2 - 1;
        if (!frame) frame = requestAnimationFrame(apply);
    }, { passive: true });
}

/* -------------------------------------------- scroll-linked effects */
function initScrollEffects() {
    const parallax = $$('[data-parallax]');
    const progressEls = $$('[data-progress]');
    if ((!parallax.length && !progressEls.length) || reduceMotion) {
        progressEls.forEach((el) => el.style.setProperty('--p', 1));
        return;
    }

    let ticking = false;
    const update = () => {
        const vh = window.innerHeight;
        parallax.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.bottom < -200 || rect.top > vh + 200) return;
            const speed = Number(el.dataset.parallax || 0.15);
            const offset = (rect.top + rect.height / 2 - vh / 2) * -speed;
            el.style.translate = `0 ${offset.toFixed(1)}px`;
        });
        progressEls.forEach((el) => {
            const rect = el.getBoundingClientRect();
            const p = Math.min(Math.max((vh * 0.85 - rect.top) / (rect.height + vh * 0.35), 0), 1);
            el.style.setProperty('--p', p.toFixed(3));
        });
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(update);
            ticking = true;
        }
    }, { passive: true });
    window.addEventListener('resize', update);
    update();
}

/* ----------------------------------------------------- word rotator */
function initRotators() {
    $$('[data-rotate]').forEach((el) => {
        const words = el.dataset.rotate.split('|');
        if (words.length < 2 || reduceMotion) return;
        let index = 0;
        setInterval(() => {
            index = (index + 1) % words.length;
            const span = document.createElement('span');
            span.className = 'rotate-word';
            span.textContent = words[index];
            el.replaceChildren(span);
        }, 2400);
    });
}

/* -------------------------------------------------- Manila clock */
function initClocks() {
    const clocks = $$('[data-clock]');
    if (!clocks.length) return;
    const format = new Intl.DateTimeFormat('en-PH', {
        hour: 'numeric', minute: '2-digit', hour12: true, timeZone: 'Asia/Manila',
    });
    const tick = () => clocks.forEach((clock) => {
        clock.textContent = format.format(new Date());
    });
    tick();
    setInterval(tick, 15000);
}

/* --------------------------------------------- contact form (AJAX) */
function initContactForm() {
    const form = $('[data-contact-form]');
    if (!form || !window.fetch) return;

    const status = $('[data-form-status]', form);
    const button = $('button[type="submit"]', form);

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        $$('[data-error-for]', form).forEach((el) => {
            el.textContent = '';
            el.hidden = true;
        });
        button.disabled = true;
        button.dataset.label ??= button.innerHTML;
        button.innerHTML = 'Sending…';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            const data = await response.json().catch(() => ({}));

            if (response.ok) {
                form.reset();
                status.className = 'rounded-xl border border-sun-500/30 bg-sun-500/10 p-4 text-sm font-semibold text-sun-300';
                status.textContent = data.message || 'Thanks! Your message has been sent.';
            } else if (response.status === 422 && data.errors) {
                Object.entries(data.errors).forEach(([field, messages]) => {
                    const holder = $(`[data-error-for="${field}"]`, form);
                    if (holder) {
                        holder.textContent = messages[0];
                        holder.hidden = false;
                    }
                });
                status.className = 'rounded-xl border border-red-400/30 bg-red-400/10 p-4 text-sm font-semibold text-red-200';
                status.textContent = 'Please check the highlighted fields.';
            } else {
                status.className = 'rounded-xl border border-red-400/30 bg-red-400/10 p-4 text-sm font-semibold text-red-200';
                status.textContent = data.message || (response.status === 429
                    ? 'Too many messages — please try again in a minute.'
                    : 'Something went wrong. Please try again or message me on LinkedIn.');
            }
        } catch {
            status.className = 'rounded-xl border border-red-400/30 bg-red-400/10 p-4 text-sm font-semibold text-red-200';
            status.textContent = 'Network error — please try again.';
        } finally {
            status.hidden = false;
            button.disabled = false;
            button.innerHTML = button.dataset.label;
        }
    });
}

/* ------------------------------------------- video testimonials carousel */
function initVideoCarousels() {
    $$('[data-video-carousel]').forEach((root) => {
        const track = $('[data-vt-track]', root);
        if (!track) return;
        const cards = $$('.vt-card', track);
        const dots = $$('[data-vt-dots] span', root);
        const prev = $('[data-vt-prev]', root);
        const next = $('[data-vt-next]', root);

        const step = () => (cards[0]?.getBoundingClientRect().width || 280) + 16;
        const update = () => {
            const max = track.scrollWidth - track.clientWidth - 2;
            root.classList.toggle('vt-static', max <= 0);
            if (prev) prev.disabled = track.scrollLeft <= 2;
            if (next) next.disabled = track.scrollLeft >= max;
            const index = Math.min(Math.round(track.scrollLeft / step()), dots.length - 1);
            dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
        };
        prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: reduceMotion ? 'auto' : 'smooth' }));
        next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: reduceMotion ? 'auto' : 'smooth' }));
        track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
        window.addEventListener('resize', update);
        update();

        cards.forEach((card) => {
            const video = $('video', card);
            const play = $('[data-vt-play]', card);
            play?.addEventListener('click', () => {
                video.controls = true;
                video.play();
            });
            video?.addEventListener('play', () => {
                card.classList.add('is-playing');
                cards.forEach((other) => {
                    if (other !== card) $('video', other)?.pause();
                });
            });
            video?.addEventListener('ended', () => {
                card.classList.toggle('is-playing', false);
                video.controls = false;
            });
        });
    });
}

/* ------------------------------------------------------------ boot */
function boot() {
    document.documentElement.classList.add('hero-ready');
    if (reduceMotion) $$('svg[data-smil]').forEach((svg) => svg.pauseAnimations?.());
    initHeader();
    initMobileMenu();
    initReveals();
    initCounters();
    initNeuralCanvas();
    initSpotlight();
    initMagnetic();
    initTilt();
    initFacets();
    initScrollEffects();
    initRotators();
    initClocks();
    initContactForm();
    initVideoCarousels();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
