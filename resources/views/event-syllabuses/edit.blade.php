@extends('layouts.app')

@section('title', 'Edit Silabus Event')

@section('content')
  <x-page-header
    :title="'Edit Silabus: ' . $eventSyllabus->title"
    subtitle="Perbarui modul materi event."
    :back="route('event-syllabuses.index')"
  />

  <form action="{{ route('event-syllabuses.update', $eventSyllabus) }}" method="POST" class="form-card form-narrow">
    @csrf
    @method('PUT')

    <x-form.event-select :events="$events" :value="$eventSyllabus->event_id" />
    <x-form.input name="title" label="Judul Modul" :value="$eventSyllabus->title" maxlength="255" required />

    <div class="form-row">
      <x-form.input name="module_number" type="number" label="Nomor Modul" :value="$eventSyllabus->module_number" min="1" max="255" required />
      <x-form.input name="duration" type="number" label="Durasi (menit)" :value="$eventSyllabus->duration" min="1" max="65535" required />
    </div>

    <x-form.textarea name="description" label="Deskripsi" :value="$eventSyllabus->description" rows="4" />

    <x-form.actions :cancel="route('event-syllabuses.index')" submit="Perbarui Silabus" />
  </form>
@endsection
