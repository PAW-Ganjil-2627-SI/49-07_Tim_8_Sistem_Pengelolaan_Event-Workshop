@extends('layouts.app')

@section('title', 'Daftar Ticket Tiers / Categories')

@section('content')
  <x-page-header
    title="Kategori Tiket"
    subtitle="Atur harga, kuota, dan sisa kursi tiap kategori tiket."
    :create="route('ticket-tiers.create')"
    create-label="Tambah Kategori Tiket"
  />

  <x-filter-bar :action="route('ticket-tiers.index')">
    <x-filter-select name="event_id" label="Event" :options="$events->pluck('title', 'id')" />
  </x-filter-bar>

  <x-table-card :items="$ticketTiers">
    <x-slot:head>
      <th>Kategori Tiket</th>
      <th>Event</th>
      <th class="num">Harga</th>
      <th class="num">Kuota</th>
      <th class="num">Sisa Kursi</th>
      <th style="text-align: center;">Aksi</th>
    </x-slot:head>

    @forelse ($ticketTiers as $tier)
      <tr>
        <td class="cell-title">{{ $tier->tier_name }}</td>
        <td>{{ $tier->event->title ?? 'Event #' . $tier->event_id }}</td>
        <td class="num">{{ $tier->formatted_price }}</td>
        <td class="num">{{ $tier->quota }}</td>
        <td class="num">{{ $tier->available_seats }}</td>
        <td>
          <x-row-actions
            :edit="route('ticket-tiers.edit', $tier)"
            :destroy="route('ticket-tiers.destroy', $tier)"
            confirm="Hapus kategori tiket ini beserta benefit dan registrasinya?"
          />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="6" class="table-empty">Belum ada data kategori tiket.</td>
      </tr>
    @endforelse
  </x-table-card>
@endsection
