<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <title>Besarch Post - Blog</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
  <!-- Google Fonts (Plus Jakarta Sans) -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  @yield('extra_css')
  <style>
    body {
      font-family: 'Kantumruy Pro', sans-serif;
      background-color: #f9fafb;
      color: #1F2937;
      transition: background 0.3s, color 0.3s;
    }
    .bg-primary-custom { background: #1E40AF !important; color: #fff !important; }
    .text-primary-custom { color: #205583 !important; }
    .card-hover:hover {
      box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.09), 0 4px 6px -4px rgb(0 0 0 / 0.09) !important;
      transform: translateY(-2px) scale(1.01);
      transition: box-shadow 0.3s, transform 0.3s;
    }
    .rounded-lg { border-radius: 0.8rem !important; }
    .rounded-full { border-radius: 9999px !important; }
    .subtle-light { color: #000000; }
    .popular-img { width: 4rem; height: 4rem; object-fit: cover; border-radius: 0.5rem; }
    .category-btn {
      background-color: #f3f4f6;
      color: #1F2937;
      border: none;
      font-weight: 500;
      transition: background 0.2s, color 0.2s;
    }
    .category-btn:hover, .category-btn.active {
      background-color: #1E40AF;
      color: #fff;
    }
    .footer-icon:hover { color: #1E40AF !important; }
    .hero-bg {
      background-size: cover;
      background-position: center;
      position: relative;
      height: 420px;
      border-radius: 0.9rem;
      overflow: hidden;
    }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,.62), rgba(0,0,0,.35), transparent);
      z-index: 1;
    }
    .hero-content {
      position: absolute;
      bottom: 0;
      left: 0;
      padding: 2rem 2.5rem;
      color: #fff;
      z-index: 2;
      max-width: 60%;
    }
    .theme-toggle {
  background: none;
  border: none;
  font-size: 1.5rem;
  display: flex;
  align-items: center;
  color: inherit;
  transition: color 0.2s;
  padding: 0.5rem;
}
@media (max-width: 767.98px) {
  .theme-toggle {
    font-size: 1.25rem;
    padding: 0.25rem;
  }
}
    .theme-toggle {
      background: none;
      border: none;
      font-size: 1.5rem;
      line-height: 1;
      cursor: pointer;
      margin-left: 0.5rem;
      color: inherit;
      transition: color 0.2s;
      display: flex;
      align-items: center;
    }
    .theme-toggle .bi { vertical-align: middle; }
    @media (max-width: 992px) {
      .hero-content { max-width: 100%; padding: 1.5rem; }
      .hero-bg { height: 250px; }
    }
    /* Mobile header tweaks */
    .navbar .navbar-brand { display: flex; align-items: center; gap: .5rem; }
    .navbar .navbar-brand svg { width: 28px; height: 28px; }
    .nav-link { padding: .5rem 0.75rem; }
    .dropdown .rounded-full.border { border-color: rgba(0,0,0,0.08); }
    @media (max-width: 991.98px) {
      .navbar { padding: .45rem 1rem; }
      .navbar .nav-link { font-size: .95rem; }
      .theme-toggle { font-size: 1.25rem; }
    }

    /* Desktop header polish */
    .navbar { backdrop-filter: blur(4px); }
    .navbar .nav-link { color: rgba(15,23,42,0.85); }
    .navbar .nav-link:hover { color: #1E40AF; text-decoration: none; }
    .navbar .btn-outline-light { background: transparent; border-color: rgba(15,23,42,0.08); color: #0f172a; }
    body.dark-mode .navbar .btn-outline-light { color: #F3F4F6; border-color: rgba(255,255,255,0.06); }
  /* Create post icon color - default and dark mode */
  .create-icon { color: #0f172a; }
  body.dark-mode .create-icon { color: #ff8c1a !important; }
    /* If you want FAB to hide on large screens uncomment below */
    @media (min-width: 992px) { .fab-create { display: none; } }
    

    /* Dark mode styles */
    body.dark-mode {
      background: #181C23;
      color: #F3F4F6;
    }
    body.dark-mode .bg-white,
    body.dark-mode .card {
      background: #222736 !important;
      color: #F3F4F6 !important;
      border-color: #34394e !important;
    }
    body.dark-mode .category-btn {
      background: #23283a;
      color: #F3F4F6;
    }
    body.dark-mode .category-btn:hover,
    body.dark-mode .category-btn.active {
      background: #3B82F6;
      color: #fff;
    }
    body.dark-mode .navbar,
    body.dark-mode .navbar-collapse,
    body.dark-mode .bg-white {
      background: #1a1d26!important;
      color: #F3F4F6 !important;
    }
    body.dark-mode .footer-icon { color: #b5b9c7 !important; }
    body.dark-mode .footer-icon:hover { color: #3B82F6 !important; }
    body.dark-mode .subtle-light { color: #ffffff !important; }
    body.dark-mode .form-control,
    body.dark-mode .input-group-text {
      background: #23283a;
      color: #F3F4F6;
      border-color: #34394e;
    }
    body.dark-mode .form-control:focus {
      background: #23283a;
      color: #F3F4F6;
      border-color: #3B82F6;
    }
    /* Placeholder colors in dark mode for inputs and textareas */
    body.dark-mode ::-webkit-input-placeholder { color: #9aa3b2 !important; opacity: 1; }
    body.dark-mode :-ms-input-placeholder { color: #9aa3b2 !important; opacity: 1; }
    body.dark-mode ::placeholder { color: #9aa3b2 !important; opacity: 1; }
    body.dark-mode .form-control::placeholder { color: #9aa3b2 !important; opacity: 1; }
    body.dark-mode .hero-bg .hero-overlay {
      background: linear-gradient(to top, rgba(0,0,0,.82), rgba(0,0,0,.5), transparent);
    }
    body.dark-mode .theme-toggle .bi-sun {
      color: #ffc107;
    }
    body:not(.dark-mode) .theme-toggle .bi-moon {
      color: #333;
    }
    /* Improve contrast in dark mode for common text utilities */
    body.dark-mode .text-dark,
    body.dark-mode .card-title a.text-dark,
    body.dark-mode a.text-dark {
      color: #F3F4F6 !important;
    }
    body.dark-mode .text-primary-custom {
      color: #93c5fd !important; /* lighter blue for visibility */
    }
    body.dark-mode a:hover,
    body.dark-mode a:focus {
      color: #e6f2ff !important;
      text-decoration: none;
    }
    /* Dropdown / menu styles in dark mode */
    body.dark-mode .dropdown-menu {
      background: #222736;
      color: #F3F4F6;
      border: 1px solid #34394e;
    }
    body.dark-mode .dropdown-item {
      color: #e6eef8;
    }
    body.dark-mode .dropdown-item:hover,
    body.dark-mode .dropdown-item:focus {
      background: #2b3043;
      color: #fff;
    }
    /* Offcanvas / mobile menu dark mode */
    body.dark-mode .offcanvas {
      background: #1a1d26 !important;
      color: #F3F4F6 !important;
    }
    body.dark-mode .offcanvas .offcanvas-header,
    body.dark-mode .offcanvas .offcanvas-body {
      background: transparent !important;
      color: #F3F4F6 !important;
    }
    body.dark-mode .offcanvas .nav-link {
      color: #e6eef8 !important;
    }
    body.dark-mode .offcanvas .nav-link:hover {
      color: #fff !important;
    }
    /* Ensure offcanvas header controls show above background */
    .offcanvas .offcanvas-header .btn,
    .offcanvas .offcanvas-header .btn-close {
      z-index: 50;
    }
  </style>
</head>
<body>
  <script>
    // Synchronously apply saved theme early to avoid flash of wrong theme.
    try {
      var __savedTheme = null;
      try { __savedTheme = localStorage.getItem('theme'); } catch(e) { __savedTheme = null; }
      if (__savedTheme === 'dark') {
        document.documentElement.classList.add('dark-mode');
        document.body && document.body.classList && document.body.classList.add('dark-mode');
      } else {
        document.documentElement.classList.remove('dark-mode');
        document.body && document.body.classList && document.body.classList.remove('dark-mode');
      }
    } catch (e) { /* ignore */ }
  </script>
  <!-- Header -->
  @include('includes.header')

  <!-- Offcanvas mobile menu -->
  @include('includes.mobile-menu')

  <!-- Hero Section (hidden on create post) -->
  @unless(request()->routeIs('posts.create', 'posts.edit', 'auth.profile', 'dashboard.index'))
    @include('includes.hero-section')
  @endunless

  <!-- Main Content -->
  
  <main class="container">
    
    @yield('content')
    
  </main>

  <!-- Footer -->
  @include('includes.footer')

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function(){
      // Theme toggler supporting multiple toggle buttons (header and mobile)
      const toggles = Array.from(document.querySelectorAll('[data-theme-toggle], #themeToggle, #mobileThemeToggle'));
      const headerIcon = document.getElementById('themeIcon');
      const mobileIcon = document.getElementById('mobileThemeIcon');

      function setIcons(mode) {
        [headerIcon, mobileIcon].forEach(icon => {
          if(!icon) return;
          icon.classList.remove('bi-moon', 'bi-sun');
          icon.classList.add(mode === 'dark' ? 'bi-sun' : 'bi-moon');
        });
      }

      function applyTheme(mode) {
        if(mode === 'dark') document.documentElement.classList.add('dark-mode'), document.body.classList.add('dark-mode');
        else document.documentElement.classList.remove('dark-mode'), document.body.classList.remove('dark-mode');
        setIcons(mode);
        try { localStorage.setItem('theme', mode); } catch(e) { /* ignore */ }
        toggles.forEach(t => t.setAttribute('aria-pressed', mode === 'dark'));
      }

      function toggleTheme() {
        const next = document.documentElement.classList.contains('dark-mode') ? 'light' : 'dark';
        applyTheme(next);
      }

      function initTheme() {
        const stored = (() => { try { return localStorage.getItem('theme'); } catch(e) { return null; }})();
        const initial = stored === 'dark' ? 'dark' : 'light';
        applyTheme(initial);

        // attach handlers
        toggles.forEach(t => {
          try { t.removeEventListener('click', t._handler); } catch(e) {}
          t._handler = toggleTheme;
          t.addEventListener('click', t._handler);
        });
      }

      if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initTheme);
      else initTheme();
    })();
  </script>
  <script>
    // Header search: filter posts by title and category
    (function(){
      const searchInput = document.getElementById('headerSearchInput');
      const searchBtn = document.getElementById('headerSearchBtn');
      const searchToggle = document.getElementById('headerSearchToggle');
      const posts = Array.from(document.querySelectorAll('.col-md-6'));

      function normalize(s){ return (s || '').toString().trim().toLowerCase(); }

      function runSearch() {
        const q = normalize(searchInput && searchInput.value);
        if(!q) {
          posts.forEach(p => p.style.display = '');
          return;
        }
        posts.forEach(p => {
          const title = normalize(p.querySelector('.card-title') && p.querySelector('.card-title').innerText);
          const category = normalize(p.querySelector('.text-primary-custom') && p.querySelector('.text-primary-custom').innerText);
          const body = normalize(p.innerText);
          const match = title.includes(q) || category.includes(q) || body.includes(q);
          p.style.display = match ? '' : 'none';
        });
      }

      if(searchBtn) searchBtn.addEventListener('click', runSearch);
      if(searchInput) searchInput.addEventListener('keydown', function(e){ if(e.key === 'Enter'){ e.preventDefault(); runSearch(); } });

      // Mobile: toggle a small inline search field in navbar (in offcanvas area we keep existing links)
      if(searchToggle) {
        searchToggle.addEventListener('click', function(){
          // show a temporary input in the header (before the controls)
          const existing = document.getElementById('mobileInlineSearch');
          if(existing) { existing.remove(); return; }
          const form = document.createElement('form');
          form.id = 'mobileInlineSearch';
          form.className = 'd-flex w-100 mb-2';
          form.innerHTML = '<input id="mobileSearchInput" class="form-control me-2" type="search" placeholder="Search posts..."> <button class="btn btn-primary" type="button">Search</button>';
          const nav = document.querySelector('.navbar .container');
          nav.insertBefore(form, nav.firstChild);
          const input = document.getElementById('mobileSearchInput');
          const btn = form.querySelector('button');
          if(input) input.focus();
          btn.addEventListener('click', function(){
            const q = input.value.trim().toLowerCase();
            // copy query to header search input and run same search
            if(searchInput) searchInput.value = q;
            runSearch();
          });
        });
      }
    })();
  </script>
</body>
</html>