@extends('layouts.app')

@section('title', 'Edit Speaker')

@section('content')
  <x-page-header
    :title="'Edit Speaker: ' . $speaker->name"
    subtitle="Perbarui profil pembicara."
    :back="route('speakers.index')"
  />

  <form action="{{ route('speakers.update', $speaker) }}" method="POST" class="form-card form-narrow">
    @csrf
    @method('PUT')

    <x-form.input name="name" label="Nama Lengkap" :value="$speaker->name" maxlength="150" required />
    <x-form.input name="email" type="email" label="Alamat Email" :value="$speaker->email" maxlength="150" required />

    <div class="form-row">
      <x-form.input name="expertise" label="Keahlian" :value="$speaker->expertise" maxlength="255" required />
      <x-form.input name="institution" label="Institusi / Perusahaan" :value="$speaker->institution" maxlength="150" required />
    </div>

    <x-form.select
      name="event_id"
      label="Event yang Paling Sering Diisi"
      help="Opsional. Pilih event yang paling sering diisi oleh speaker ini."
    >
      <option value="">-- Belum ditentukan --</option>
      @foreach ($events as $event)
        <option value="{{ $event->id }}" @selected(old('event_id', $speaker->event_id) == $event->id)>{{ $event->title }}</option>
      @endforeach
    </x-form.select>

    <x-form.textarea name="bio" label="Biografi Singkat" :value="$speaker->bio" rows="4" />

    <x-form.actions :cancel="route('speakers.index')" submit="Perbarui Speaker" />
  </form>
@endsection
