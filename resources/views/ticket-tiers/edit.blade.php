@extends('layouts.app')

@section('title', 'Edit Ticket Tier / Category')

@section('content')
  <x-page-header
    :title="'Edit Kategori Tiket: ' . $ticketTier->tier_name"
    subtitle="Perbarui harga, kuota, dan sisa kursi."
    :back="route('ticket-tiers.index')"
  />

  <form action="{{ route('ticket-tiers.update', $ticketTier) }}" method="POST" class="form-card form-narrow">
    @csrf
    @method('PUT')

    <x-form.event-select :events="$events" :value="$ticketTier->event_id" />
    <x-form.input name="tier_name" label="Nama Kategori Tiket" :value="$ticketTier->tier_name" maxlength="100" placeholder="Contoh: Early Bird, VIP, Regular" required />
    <x-form.input name="price" type="number" label="Harga (Rp)" :value="$ticketTier->price" min="0" step="any" required />

    <div class="form-row">
      <x-form.input name="quota" type="number" label="Kuota Total" :value="$ticketTier->quota" min="0" required />
      <x-form.input name="available_seats" type="number" label="Sisa Kursi Tersedia" :value="$ticketTier->available_seats" min="0" help="Tidak boleh melebihi kuota total." required />
    </div>

    <x-form.actions :cancel="route('ticket-tiers.index')" submit="Perbarui Kategori Tiket" />
  </form>
@endsection
