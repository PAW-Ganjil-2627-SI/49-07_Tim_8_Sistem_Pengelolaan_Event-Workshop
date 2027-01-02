@extends('layouts.app')

@section('title', 'Tambah Speaker')

@section('content')
  <x-page-header
    title="Tambah Speaker"
    subtitle="Isi profil pembicara baru."
    :back="route('speakers.index')"
  />

  <form action="{{ route('speakers.store') }}" method="POST" class="form-card form-narrow">
    @csrf

    <x-form.input name="name" label="Nama Lengkap" maxlength="150" required />
    <x-form.input name="email" type="email" label="Alamat Email" maxlength="150" required />

    <div class="form-row">
      <x-form.input name="expertise" label="Keahlian" maxlength="255" required />
      <x-form.input name="institution" label="Institusi / Perusahaan" maxlength="150" required />
    </div>

    <x-form.select
      name="event_id"
      label="Event yang Paling Sering Diisi"
      help="Opsional. Pilih event yang paling sering diisi oleh speaker ini."
    >
      <option value="">-- Belum ditentukan --</option>
      @foreach ($events as $event)
        <option value="{{ $event->id }}" @selected(old('event_id') == $event->id)>{{ $event->title }}</option>
      @endforeach
    </x-form.select>

    <x-form.textarea name="bio" label="Biografi Singkat" rows="4" />

    <x-form.actions :cancel="route('speakers.index')" submit="Simpan Speaker" />
  </form>
@endsection
