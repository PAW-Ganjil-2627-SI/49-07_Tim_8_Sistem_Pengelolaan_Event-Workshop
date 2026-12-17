@extends('layouts.guest')

@section('title', 'Masuk ke Akun')

@section('content')
  <form action="{{ route('login') }}" method="POST">
    @csrf

    <x-form.input name="email" type="email" label="Alamat Email" autocomplete="email" required autofocus />
    <x-form.input name="password" type="password" label="Password" autocomplete="current-password" required />

    <div class="form-group">
      <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.875rem; color: var(--slate-700); cursor: pointer;">
        <input type="checkbox" name="remember" @checked(old('remember'))>
        Ingat Saya
      </label>
    </div>

    <button type="submit" class="btn btn-primary">Login</button>
  </form>
@endsection

@section('switch')
  Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
@endsection
