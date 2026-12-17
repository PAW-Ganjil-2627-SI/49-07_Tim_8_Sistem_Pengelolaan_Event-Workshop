@extends('layouts.app')

@section('title', 'Tambah Ticket Benefit')

@section('content')
  <x-page-header
    title="Tambah Benefit Tiket"
    subtitle="Tambahkan fasilitas untuk satu kategori tiket."
    :back="route('ticket-benefits.index')"
  />

  <form action="{{ route('ticket-benefits.store') }}" method="POST" class="form-card form-narrow">
    @csrf

    <x-form.select name="ticket_tier_id" label="Kategori Tiket" required>
      <option value="">Pilih kategori tiket</option>
      @foreach ($ticketTiers as $tier)
        <option value="{{ $tier->id }}" @selected(old('ticket_tier_id') == $tier->id)>
          {{ $tier->tier_name }} - {{ $tier->event->title ?? 'Event #' . $tier->event_id }}
        </option>
      @endforeach
    </x-form.select>
    <x-form.input name="benefit" label="Nama / Deskripsi Benefit" maxlength="255" placeholder="Contoh: Akses video rekaman, sertifikat, merchandise" required />

    <x-form.actions :cancel="route('ticket-benefits.index')" submit="Simpan Benefit" />
  </form>
@endsection
