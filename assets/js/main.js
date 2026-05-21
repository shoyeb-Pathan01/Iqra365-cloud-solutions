// ============================================================
// Iqra365 Cloud Solutions — Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

  // ── Page Loader ──
  const loader = document.getElementById('page-loader');
  if (loader) {
    window.addEventListener('load', () => {
      setTimeout(() => loader.classList.add('hidden'), 400);
    });
  }

  // ── Logo Swap Helper ──
  function updateLogo(theme) {
    const logo = document.getElementById('site-logo');
    const footerLogos = document.querySelectorAll('.footer-logo-img');
    if (logo) {
      const src = theme === 'dark' ? logo.dataset.dark : logo.dataset.light;
      // Fade out → swap src → fade in for smooth transition
      logo.style.opacity = '0';
      logo.style.transform = 'scale(0.92)';
      setTimeout(() => {
        logo.src = src;
        logo.style.opacity = '1';
        logo.style.transform = 'scale(1)';
      }, 180);
    }
    // Also swap any footer logos
    footerLogos.forEach(fl => {
      const src = theme === 'dark' ? fl.dataset.dark : fl.dataset.light;
      fl.style.opacity = '0';
      setTimeout(() => {
        fl.src = src;
        fl.style.opacity = '1';
      }, 180);
    });
  }

  // ── Theme Toggle ──
  const themeToggle = document.querySelector('.theme-toggle');
  const savedTheme = localStorage.getItem('iqra365-theme') || 'dark';

  // Apply saved theme on load immediately (before DOMContentLoaded paint)
  document.documentElement.setAttribute('data-theme', savedTheme);
  updateThemeIcon(savedTheme);
  // Set correct logo on initial load (no animation needed)
  (function applyInitialLogo() {
    const logo = document.getElementById('site-logo');
    if (logo) {
      logo.src = savedTheme === 'dark' ? logo.dataset.dark : logo.dataset.light;
    }
    document.querySelectorAll('.footer-logo-img').forEach(fl => {
      fl.src = savedTheme === 'dark' ? fl.dataset.dark : fl.dataset.light;
    });
  })();

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const current = document.documentElement.getAttribute('data-theme');
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      localStorage.setItem('iqra365-theme', next);
      updateThemeIcon(next);
      updateLogo(next);
    });
  }

  function updateThemeIcon(theme) {
    if (themeToggle) {
      themeToggle.innerHTML = theme === 'dark' ? '☀️' : '🌙';
      themeToggle.setAttribute('title', theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode');
    }
  }

  // ── Sticky Navbar ──
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 20);
    });
  }

  // ── Mobile Menu ──
  const hamburger = document.querySelector('.hamburger');
  const mobileNav = document.querySelector('.mobile-nav');
  if (hamburger && mobileNav) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('active');
      mobileNav.classList.toggle('open');
    });
    document.addEventListener('click', (e) => {
      if (!hamburger.contains(e.target) && !mobileNav.contains(e.target)) {
        hamburger.classList.remove('active');
        mobileNav.classList.remove('open');
      }
    });
  }

  // ── Back to Top ──
  const backToTop = document.getElementById('back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('visible', window.scrollY > 400);
    });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // ── Scroll Reveal ──
  const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
  if (revealEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => observer.observe(el));
  }

  // ── Animated Counters ──
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(el => counterObserver.observe(el));
  }

  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-count'));
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    const timer = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = Math.floor(current) + suffix;
      if (current >= target) clearInterval(timer);
    }, 16);
  }

  // ── Portfolio Filter ──
  const filterBtns = document.querySelectorAll('.filter-btn');
  const portfolioItems = document.querySelectorAll('.portfolio-card');
  if (filterBtns.length) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.getAttribute('data-filter');
        portfolioItems.forEach(item => {
          const category = item.getAttribute('data-category');
          if (filter === 'all' || category === filter) {
            item.style.display = '';
            item.style.animation = 'fadeIn 0.4s ease';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });
  }

  // ── Contact Form ──
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = contactForm.querySelector('[type="submit"]');
      const origText = btn.innerHTML;
      btn.innerHTML = '<span class="spinner"></span> Sending...';
      btn.disabled = true;
      try {
        const formData = new FormData(contactForm);
        const res = await fetch('contact-handler.php', { method: 'POST', body: formData });
        const data = await res.json();
        showFormMessage(contactForm, data.success ? 'success' : 'error', data.message);
        if (data.success) contactForm.reset();
      } catch {
        showFormMessage(contactForm, 'error', 'Something went wrong. Please try again.');
      } finally {
        btn.innerHTML = origText;
        btn.disabled = false;
      }
    });
  }

  function showFormMessage(form, type, message) {
    let msg = form.querySelector('.form-message');
    if (!msg) { msg = document.createElement('div'); msg.className = 'form-message'; form.prepend(msg); }
    msg.className = `form-message flash flash-${type}`;
    msg.textContent = message;
    setTimeout(() => msg.remove(), 6000);
  }

  // ── Password Strength ──
  const pwInput = document.getElementById('password');
  if (pwInput) {
    pwInput.addEventListener('input', () => {
      const val = pwInput.value;
      const bar = document.getElementById('pw-strength-bar');
      const label = document.getElementById('pw-strength-label');
      if (!bar) return;
      let strength = 0;
      if (val.length >= 8) strength++;
      if (/[A-Z]/.test(val)) strength++;
      if (/[0-9]/.test(val)) strength++;
      if (/[^A-Za-z0-9]/.test(val)) strength++;
      const levels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
      const colors = ['', '#ef4444', '#f59e0b', '#3b82f6', '#22c55e'];
      bar.style.width = (strength * 25) + '%';
      bar.style.background = colors[strength];
      if (label) { label.textContent = levels[strength]; label.style.color = colors[strength]; }
    });
  }

  // ── Active Nav Link ──
  const currentPath = window.location.pathname.split('/').pop();
  document.querySelectorAll('.nav-links a, .mobile-nav a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPath || (currentPath === '' && href === 'index.php')) {
      link.classList.add('active');
    }
  });

  // ── Newsletter Form ──
  document.querySelectorAll('.newsletter-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = form.querySelector('input[type="email"]').value;
      const btn = form.querySelector('button');
      btn.textContent = '...';
      btn.disabled = true;
      try {
        const fd = new FormData(); fd.append('email', email); fd.append('action', 'subscribe');
        const res = await fetch('newsletter-handler.php', { method: 'POST', body: fd });
        const data = await res.json();
        btn.textContent = data.success ? '✓' : '!';
        if (data.success) form.reset();
      } catch { btn.textContent = '!'; }
      setTimeout(() => { btn.textContent = '→'; btn.disabled = false; }, 3000);
    });
  });

});
