@extends('layouts/blankLayout')

@section('title', 'Login - Inventa')

@section('page-style')
  <!-- Page -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}">
  <style>
    /* 🌈 Aurora Theme */
    body {
      background: linear-gradient(135deg, #3B82F6, #9333EA);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }

    .card {
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .app-brand-text {
      color: #3B82F6 !important;
      font-size: 1.8rem;
    }

    .btn-primary {
      background-color: #3B82F6 !important;
      border: none;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #2563EB !important;
      transform: scale(1.02);
    }

    .text-muted {
      color: #6b7280 !important;
    }

    .app-brand img {
      border-radius: 10px;
    }
  </style>
@endsection

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
      <!-- Login Card -->
      <div class="card">
        <div class="card-body text-center">
          <!-- Logo -->
          <div class="app-brand justify-content-center mb-3">
            <a href="/" class="app-brand-link gap-2">
              <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/logo-inventa.png') }}" alt="Inventa Logo" width="50" onerror="this.style.display='none'">
              </span>
              <span class="app-brand-text demo fw-bolder">Inventa</span>
            </a>
          </div>
          <!-- /Logo -->

          <h4 class="mb-2">Selamat Datang 👋</h4>
          <p class="mb-4 text-muted">Masuk untuk melanjutkan ke dashboard</p>

          @if (session('message'))
            <div @class([
                'alert',
                'alert-danger' => session('isError'),
                'alert-success' => !session('isError'),
            ]) role="alert">
              {{ session('message') }}
            </div>
          @endif

          <form id="formAuthentication" class="mb-3" action="{{ route('auth-login.post') }}" method="POST">
            @csrf
            <div class="mb-3 text-start">
              <label for="username" class="form-label">Nama Pengguna</label>
              <input type="text" class="form-control" id="username" name="username"
                     placeholder="Masukkan nama pengguna" value="{{ old('username') }}" autofocus>
              @error('username')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <div class="mb-3 text-start form-password-toggle">
              <label class="form-label" for="password">Kata Sandi</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password"
                       placeholder="••••••••" aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
              @error('password')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
          </form>

          <p class="text-center text-muted small mt-3 mb-0">
            © 2025 Inventa — Sistem Manajemen Stok
          </p>
        </div>
      </div>
      <!-- /Login Card -->
    </div>
  </div>
</div>
@endsection
