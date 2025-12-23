
<!-- Header -->
  <nav class="navbar navbar-expand-lg sticky-top shadow-sm bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('posts.index') }}">
        <img src="/storage/images/logo.png" alt="Logo" width="36" height="36" class="d-inline-block align-text-top">
        <span class="fs-4 fw-bold text-primary-custom">Besarch Post</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse d-none d-lg-flex" id="mainNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="{{ route('posts.index') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">Categories</a></li>
          @if(Auth::user())
          <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="{{ route('dashboard.index') }}">Dashboard</a></li>
          @endif
          <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">About</a></li>
          <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">Contact</a></li>
        </ul>

        <div class="d-flex align-items-center gap-2">

          <div class="d-flex align-items-center gap-2 rounded-full shadow-sm" style="background: rgba(0,0,0,0.03);">
            <a class="btn btn-sm d-flex align-items-center rounded-full create-btn" href="{{ route('posts.create') }}" title="Create Post">
            <i class="bi bi-pencil fs-5 create-icon"></i>
          </a>

          <!-- Dark/Light Mode Toggle -->
          <button id="themeToggle" data-theme-toggle class="theme-toggle" aria-label="Toggle dark mode">
            <i id="themeIcon" class="bi bi-moon"></i>
          </button>

          </div>

          <!-- Mobile search toggle -->
          <button id="headerSearchToggle" class="btn btn-light p-2 rounded-full d-md-none" aria-label="Search toggle">
            <i class="bi bi-search"></i>
          </button>

          <!-- Profile dropdown -->
          <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none ms-2" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="{{ Auth::user()?->avatar ? asset('storage/' . Auth::user()->avatar) : asset('storage/images/default-avt.png') }}" alt="Profile" width="36" height="36" class="rounded-full border" style="object-fit:cover;">
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
              <li><h6 class="dropdown-header">Signed in as:<br><small class="subtle-light fs-6">{{ Auth::user()->name ?? 'Guest' }}</small></h6></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="{{ route('auth.profile') }}">Profile</a></li>
              <li><a class="dropdown-item" href="#">Settings</a></li>
              <li><a class="dropdown-item" href="{{ route('posts.create') }}">Create Post</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Logout</a></li>
              
            </ul>
          </div>
        </div>
      </div>
    </div>
  </nav>
  <style>
    .navbar-toggler { 
      border: none;
      padding: 0.25rem 0.5rem;
      
    }
    
    .navbar-toggler:hover { background: rgba(0,0,0,0.05); color: #205583;}
    .navbar-toggler:focus { box-shadow: none; outline: none; }
  </style>