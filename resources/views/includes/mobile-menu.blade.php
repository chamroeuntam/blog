<!-- Offcanvas mobile menu -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title flex-grow-1 mb-0" id="mobileMenuLabel">Menu</h5>
      <div class="d-flex align-items-center ms-2">
        <button class="btn btn-outline-secondary btn-sm me-2" id="mobileThemeToggle" data-theme-toggle aria-label="Toggle theme">
          <i id="mobileThemeIcon" class="bi bi-moon"></i>
        </button>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
    </div>
    <div class="offcanvas-body">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">Categories</a></li>
        <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">Contact</a></li>
        <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="{{ route('posts.create') }}">Create Post</a></li>
        <li class="nav-item"><a class="nav-link subtle-light fw-medium" href="#">Profile</a></li>
      </ul>
      <hr>
      <div class="d-flex align-items-center gap-3 mt-3">
        @if(Auth::check())
          <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('storage/images/default-img.png') }}" alt="Profile" width="46" height="46" class="rounded-full border" style="object-fit:cover;">
          <div>
            <div class="fw-bold subtle-light">{{ Auth::user()->name }}</div>
            <small class="text-muted subtle-light">{{ Auth::user()->email }}</small>
          </div>
        @endif
      </div>
    </div>
  </div>