@extends('layouts.app')

@section('title', 'Edit Attendee / Peserta')

@section('content')
  <x-page-header
    :title="'Edit Peserta: ' . $attendee->full_name"
    subtitle="Perbarui data diri peserta."
    :back="route('attendees.index')"
  />

  <form action="{{ route('attendees.update', $attendee) }}" method="POST" class="form-card form-narrow">
    @csrf
    @method('PUT')

    <x-form.input name="full_name" label="Nama Lengkap" :value="$attendee->full_name" maxlength="150" required />
    <x-form.input name="email" type="email" label="Alamat Email" :value="$attendee->email" maxlength="150" required />

    <div class="form-row">
      <x-form.input name="phone" label="Nomor Telepon" :value="$attendee->phone" maxlength="25" />
      <x-form.input name="institution" label="Institusi / Instansi" :value="$attendee->institution" maxlength="150" />
    </div>

    <x-form.actions :cancel="route('attendees.index')" submit="Perbarui Peserta" />
  </form>
@endsection
