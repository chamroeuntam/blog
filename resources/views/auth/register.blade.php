@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100 py-5">
  <div class="card shadow rounded-lg" style="max-width:520px; width:100%;">
    <div class="card-body p-4">
      <h3 class="card-title mb-3 fw-bold">Create account</h3>

      @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">Full name</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control @error('name') is-invalid @enderror">
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control @error('email') is-invalid @enderror">
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-2">
          <div class="col-md-6 mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" required class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-6 mb-3">
            <label for="password_confirmation" class="form-label">Confirm</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control">
          </div>
        </div>

        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary">Create account</button>
          <a class="btn btn-outline-secondary" href="{{ route('login') }}">Already have an account? Sign in</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
<div>
    <!-- He who is contented is rich. - Laozi -->
</div>
