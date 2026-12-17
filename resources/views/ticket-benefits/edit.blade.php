@extends('layouts.app')

@section('title', 'Edit Ticket Benefit')

@section('content')
  <x-page-header
    :title="'Edit Benefit Tiket: ' . $ticketBenefit->benefit"
    subtitle="Perbarui fasilitas kategori tiket."
    :back="route('ticket-benefits.index')"
  />

  <form action="{{ route('ticket-benefits.update', $ticketBenefit) }}" method="POST" class="form-card form-narrow">
    @csrf
    @method('PUT')

    <x-form.select name="ticket_tier_id" label="Kategori Tiket" required>
      <option value="">Pilih kategori tiket</option>
      @foreach ($ticketTiers as $tier)
        <option value="{{ $tier->id }}" @selected(old('ticket_tier_id', $ticketBenefit->ticket_tier_id) == $tier->id)>
          {{ $tier->tier_name }} - {{ $tier->event->title ?? 'Event #' . $tier->event_id }}
        </option>
      @endforeach
    </x-form.select>
    <x-form.input name="benefit" label="Nama / Deskripsi Benefit" :value="$ticketBenefit->benefit" maxlength="255" placeholder="Contoh: Akses video rekaman, sertifikat, merchandise" required />

    <x-form.actions :cancel="route('ticket-benefits.index')" submit="Perbarui Benefit" />
  </form>
@endsection
