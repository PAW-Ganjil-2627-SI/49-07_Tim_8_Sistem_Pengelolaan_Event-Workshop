@extends('layouts.guest')

@section('title', 'Pendaftaran Akun Baru')

@section('content')
  <form action="{{ route('register') }}" method="POST">
    @csrf

    <x-form.input name="name" label="Nama Lengkap" maxlength="255" autocomplete="name" required autofocus />
    <x-form.input name="email" type="email" label="Alamat Email" maxlength="255" autocomplete="email" required />
    <x-form.input name="password" type="password" label="Password" autocomplete="new-password" minlength="8" help="Minimal 8 karakter." required />
    <x-form.input name="password_confirmation" type="password" label="Konfirmasi Password" autocomplete="new-password" minlength="8" required />

    <button type="submit" class="btn btn-primary">Daftar</button>
  </form>
@endsection

@section('switch')
  Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
@endsection
