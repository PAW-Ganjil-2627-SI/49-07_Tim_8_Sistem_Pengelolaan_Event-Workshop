@extends('layouts.app')

@section('title', 'Tambah Attendee / Peserta')

@section('content')
  <x-page-header
    title="Tambah Peserta"
    subtitle="Isi data diri peserta baru."
    :back="route('attendees.index')"
  />

  <form action="{{ route('attendees.store') }}" method="POST" class="form-card form-narrow">
    @csrf

    <x-form.input name="full_name" label="Nama Lengkap" maxlength="150" required />
    <x-form.input name="email" type="email" label="Alamat Email" maxlength="150" required />

    <div class="form-row">
      <x-form.input name="phone" label="Nomor Telepon" maxlength="25" />
      <x-form.input name="institution" label="Institusi / Instansi" maxlength="150" />
    </div>

    <x-form.actions :cancel="route('attendees.index')" submit="Simpan Peserta" />
  </form>
@endsection
