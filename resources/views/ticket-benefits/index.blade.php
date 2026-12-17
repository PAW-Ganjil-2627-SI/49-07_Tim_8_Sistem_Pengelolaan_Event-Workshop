@extends('layouts.app')

@section('title', 'Daftar Ticket Benefits')

@section('content')
  <x-page-header
    title="Benefit Tiket"
    subtitle="Kelola fasilitas yang didapat peserta pada tiap kategori tiket."
    :create="route('ticket-benefits.create')"
    create-label="Tambah Benefit"
  />

  <x-filter-bar :action="route('ticket-benefits.index')">
    <x-filter-select
      name="ticket_tier_id"
      label="Kategori Tiket"
      :options="$ticketTiers->mapWithKeys(fn ($tier) => [$tier->id => $tier->tier_name . ' - ' . ($tier->event->title ?? '')])"
    />
  </x-filter-bar>

  <x-table-card :items="$ticketBenefits">
    <x-slot:head>
      <th>Benefit</th>
      <th>Kategori Tiket</th>
      <th>Event</th>
      <th style="text-align: center;">Aksi</th>
    </x-slot:head>

    @forelse ($ticketBenefits as $benefit)
      <tr>
        <td class="cell-title">{{ $benefit->benefit }}</td>
        <td>{{ $benefit->ticketTier->tier_name ?? 'Tier #' . $benefit->ticket_tier_id }}</td>
        <td>{{ $benefit->ticketTier->event->title ?? '-' }}</td>
        <td>
          <x-row-actions
            :edit="route('ticket-benefits.edit', $benefit)"
            :destroy="route('ticket-benefits.destroy', $benefit)"
            confirm="Hapus benefit tiket ini?"
          />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="4" class="table-empty">Belum ada data benefit tiket.</td>
      </tr>
    @endforelse
  </x-table-card>
@endsection
