@extends('layouts.app')

@section('title', 'Tambah Silabus Event')

@section('content')
  <x-page-header
    title="Tambah Silabus"
    subtitle="Tambahkan modul materi ke sebuah event."
    :back="route('event-syllabuses.index')"
  />

  <form action="{{ route('event-syllabuses.store') }}" method="POST" class="form-card form-narrow">
    @csrf

    <x-form.event-select :events="$events" />
    <x-form.input name="title" label="Judul Modul" maxlength="255" required />

    <div class="form-row">
      <x-form.input name="module_number" type="number" label="Nomor Modul" :value="1" min="1" max="255" required />
      <x-form.input name="duration" type="number" label="Durasi (menit)" :value="60" min="1" max="65535" required />
    </div>

    <x-form.textarea name="description" label="Deskripsi" rows="4" />

    <x-form.actions :cancel="route('event-syllabuses.index')" submit="Simpan Silabus" />
  </form>
@endsection
