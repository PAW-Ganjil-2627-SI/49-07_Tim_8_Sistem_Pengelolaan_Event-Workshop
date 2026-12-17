<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - Evencraft Management System</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  @include('partials.base-styles')
  @include('partials.ui-styles')

  <style>
    body {
      align-items: center;
      justify-content: center;
      padding: 32px 16px;
    }

    .auth-box {
      width: 100%;
      max-width: 440px;
    }

    .auth-brand {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin-bottom: 24px;
    }

    .auth-title {
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--slate-900);
      margin-bottom: 20px;
    }

    .auth-box .btn-primary {
      width: 100%;
      justify-content: center;
      padding: 11px 16px;
    }

    .auth-switch {
      text-align: center;
      font-size: 0.875rem;
      color: var(--slate-600);
    }

    .auth-switch a {
      color: var(--primary);
      font-weight: 600;
    }
  </style>
</head>
<body>
  <main class="auth-box">
    <div class="auth-brand">
      <div class="brand-icon">E</div>
      <div class="brand-text">
        <h2>Evencraft</h2>
        <span>Event & Workshop System</span>
      </div>
    </div>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="form-card">
      <h1 class="auth-title">@yield('title')</h1>
      @yield('content')
    </div>

    <p class="auth-switch">@yield('switch')</p>
  </main>
</body>
</html>
