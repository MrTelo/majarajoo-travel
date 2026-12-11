const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const storage = {
  get(key, fallback) {
    try {
      return localStorage.getItem(key) || fallback;
    } catch (e) {
      return fallback;
    }
  },
  set(key, value) {
    try {
      localStorage.setItem(key, value);
    } catch (e) {
      // Storage can be blocked; the choice then lasts only for this visit.
    }
  },
};

/* Theme */
const themeToggle = document.getElementById('themeToggle');

function applyTheme(theme) {
  root.dataset.theme = theme;
  document.querySelector('meta[name="theme-color"]').content = theme === 'dark' ? '#101514' : '#588e80';
  storage.set('majarajoo-theme', theme);
}

themeToggle.addEventListener('click', () => {
  applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
});

/* Language */
const langToggle = document.getElementById('langToggle');
const titles = {
  fa: 'ماجراجو | سفر به یاد ماندنی',
  en: 'Majarajoo | Unforgettable Travel',
};

function formatNumber(n, decimals) {
  return n.toLocaleString(root.lang === 'fa' ? 'fa-IR' : 'en-US', {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals,
  });
}

function refreshCounts() {
  document.querySelectorAll('.count').forEach((el) => {
    const decimals = Number(el.dataset.decimals || 0);
    const value = el.dataset.done ? Number(el.dataset.value) : 0;
    el.textContent = formatNumber(value, decimals);
  });
}

function applyLang(lang) {
  root.lang = lang;
  root.dir = lang === 'fa' ? 'rtl' : 'ltr';
  document.title = titles[lang];
  langToggle.textContent = lang === 'fa' ? 'English' : 'فارسی';
  document.querySelectorAll('[data-ph-fa]').forEach((el) => {
    el.placeholder = lang === 'fa' ? el.dataset.phFa : el.dataset.phEn;
  });
  refreshCounts();
  storage.set('majarajoo-lang', lang);
}

langToggle.addEventListener('click', () => {
  applyLang(root.lang === 'fa' ? 'en' : 'fa');
});

/* Mobile menu */
const menuToggle = document.getElementById('menuToggle');
const nav = document.getElementById('nav');

menuToggle.addEventListener('click', () => {
  const open = nav.classList.toggle('open');
  menuToggle.classList.toggle('active', open);
  menuToggle.setAttribute('aria-expanded', String(open));
});

nav.querySelectorAll('a').forEach((link) => {
  link.addEventListener('click', () => {
    nav.classList.remove('open');
    menuToggle.classList.remove('active');
    menuToggle.setAttribute('aria-expanded', 'false');
  });
});

/* Highlight the nav link of the section in view */
const navLinks = document.querySelectorAll('.nav a[href^="#"]');
const sectionObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (!entry.isIntersecting) return;
    navLinks.forEach((link) => {
      link.classList.toggle('active', link.getAttribute('href') === `#${entry.target.id}`);
    });
  });
}, { rootMargin: '-45% 0px -50% 0px' });

document.querySelectorAll('section[id]').forEach((section) => sectionObserver.observe(section));

/* Header state and scroll progress */
const header = document.getElementById('header');
const progress = document.getElementById('progress');

function onScroll() {
  const y = window.scrollY;
  const max = root.scrollHeight - window.innerHeight;
  header.classList.toggle('scrolled', y > 20);
  progress.style.setProperty('--p', max > 0 ? y / max : 0);
}

window.addEventListener('scroll', onScroll, { passive: true });

/* Scroll reveal and count-up */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });

document.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));

function animateCount(el) {
  const target = Number(el.dataset.value);
  const decimals = Number(el.dataset.decimals || 0);
  const duration = 1600;
  const start = performance.now();

  const step = (now) => {
    const t = Math.min((now - start) / duration, 1);
    const eased = 1 - Math.pow(1 - t, 3);
    el.textContent = formatNumber(target * eased, decimals);
    if (t < 1) {
      requestAnimationFrame(step);
    } else {
      el.dataset.done = 'true';
    }
  };

  requestAnimationFrame(step);
}

const countObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      animateCount(entry.target);
      countObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

document.querySelectorAll('.count').forEach((el) => {
  if (reduceMotion) {
    el.dataset.done = 'true';
  } else {
    countObserver.observe(el);
  }
});

/* Tour scroller arrows */
document.querySelectorAll('.scroller-btn').forEach((btn) => {
  btn.addEventListener('click', () => {
    const scroller = btn.closest('.scroller-wrap').querySelector('.scroller');
    scroller.scrollBy({ left: Number(btn.dataset.dir) * 320, behavior: reduceMotion ? 'auto' : 'smooth' });
  });
});

/* Hero particles */
const canvas = document.getElementById('particles');

if (canvas && !reduceMotion) {
  const ctx = canvas.getContext('2d');
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  let width = 0;
  let height = 0;
  let particles = [];
  let heroVisible = true;
  let running = false;

  function resizeCanvas() {
    const rect = canvas.getBoundingClientRect();
    width = rect.width;
    height = rect.height;
    canvas.width = width * dpr;
    canvas.height = height * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const count = Math.min(width < 768 ? 35 : 70, Math.floor((width * height) / 14000));
    particles = Array.from({ length: count }, () => ({
      x: Math.random() * width,
      y: Math.random() * height,
      vx: (Math.random() - 0.5) * 0.35,
      vy: (Math.random() - 0.5) * 0.35,
      r: Math.random() * 1.8 + 0.6,
    }));
  }

  function drawParticles() {
    ctx.clearRect(0, 0, width, height);

    for (const p of particles) {
      p.x += p.vx;
      p.y += p.vy;
      if (p.x < 0 || p.x > width) p.vx *= -1;
      if (p.y < 0 || p.y > height) p.vy *= -1;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = 'rgba(255, 255, 255, 0.75)';
      ctx.fill();
    }

    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const a = particles[i];
        const b = particles[j];
        const d = Math.hypot(a.x - b.x, a.y - b.y);
        if (d < 120) {
          ctx.strokeStyle = `rgba(212, 183, 84, ${(1 - d / 120) * 0.35})`;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.stroke();
        }
      }
    }

    if (heroVisible) {
      requestAnimationFrame(drawParticles);
    } else {
      running = false;
    }
  }

  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);

  /* Run the animation only while the hero is on screen */
  new IntersectionObserver((entries) => {
    heroVisible = entries[0].isIntersecting;
    if (heroVisible && !running) {
      running = true;
      drawParticles();
    }
  }).observe(canvas);
}

/* Contact form (demo: nothing is sent) */
const contactForm = document.getElementById('contactForm');
const formNote = document.getElementById('formNote');
const submitBtn = contactForm.querySelector('button[type="submit"]');

contactForm.addEventListener('submit', (e) => {
  e.preventDefault();
  if (submitBtn.classList.contains('loading')) return;

  submitBtn.classList.add('loading');
  setTimeout(() => {
    submitBtn.classList.remove('loading');
    formNote.hidden = false;
    contactForm.reset();
  }, 1200);
});

/* Initial state */
applyTheme(storage.get('majarajoo-theme', 'light'));
applyLang(storage.get('majarajoo-lang', 'fa'));
onScroll();
