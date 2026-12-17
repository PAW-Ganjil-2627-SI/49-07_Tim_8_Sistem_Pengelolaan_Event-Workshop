@extends('layouts.app')

@section('title', 'Tambah Ticket Tier / Category')

@section('content')
  <x-page-header
    title="Tambah Kategori Tiket"
    subtitle="Tentukan harga dan kuota kategori tiket baru."
    :back="route('ticket-tiers.index')"
  />

  <form action="{{ route('ticket-tiers.store') }}" method="POST" class="form-card form-narrow">
    @csrf

    <x-form.event-select :events="$events" />
    <x-form.input name="tier_name" label="Nama Kategori Tiket" maxlength="100" placeholder="Contoh: Early Bird, VIP, Regular" required />
    <x-form.input name="price" type="number" label="Harga (Rp)" :value="0" min="0" step="any" required />

    <div class="form-row">
      <x-form.input name="quota" type="number" label="Kuota Total" :value="100" min="0" required />
      <x-form.input name="available_seats" type="number" label="Sisa Kursi Tersedia" :value="100" min="0" help="Tidak boleh melebihi kuota total." required />
    </div>

    <x-form.actions :cancel="route('ticket-tiers.index')" submit="Simpan Kategori Tiket" />
  </form>
@endsection
