@extends('layouts.app')

@section('title', 'Daftar Registrasi Event')

@section('content')
  <x-page-header
    title="Registrasi Event"
    subtitle="Pantau pendaftaran peserta, pembayaran, dan kehadiran."
    :create="route('event-registrations.create')"
    create-label="Tambah Registrasi"
  />

  <x-filter-bar :action="route('event-registrations.index')">
    <x-filter-select name="event_id" label="Event" :options="$events->pluck('title', 'id')" />
    <x-filter-select name="payment_status" label="Status Pembayaran" :options="['Pending' => 'Pending', 'Paid' => 'Paid', 'Cancelled' => 'Cancelled']" />
    <x-filter-select name="attendance_status" label="Status Kehadiran" :options="['Belum Hadir' => 'Belum Hadir', 'Hadir' => 'Hadir']" />
  </x-filter-bar>

  <x-table-card :items="$eventRegistrations">
    <x-slot:head>
      <th>Peserta</th>
      <th>Event</th>
      <th>Tiket</th>
      <th>Pembayaran</th>
      <th>Kehadiran</th>
      <th style="text-align: center;">Aksi</th>
    </x-slot:head>

    @forelse ($eventRegistrations as $registration)
      <tr>
        <td>
          <div class="cell-title">{{ $registration->attendee->full_name ?? 'Peserta #' . $registration->attendee_id }}</div>
          <div class="cell-sub">{{ $registration->registration_code }}</div>
        </td>
        <td>{{ $registration->event->title ?? 'Event #' . $registration->event_id }}</td>
        <td>{{ $registration->ticketTier->tier_name ?? 'Tier #' . $registration->ticket_tier_id }}</td>
        <td>
          <span @class([
            'badge',
            'badge-success' => $registration->payment_status === 'Paid',
            'badge-warning' => $registration->payment_status === 'Pending',
            'badge-danger' => $registration->payment_status === 'Cancelled',
          ])>{{ $registration->payment_status }}</span>
        </td>
        <td>
          <span @class([
            'badge',
            'badge-success' => $registration->attendance_status === 'Hadir',
            'badge-neutral' => $registration->attendance_status !== 'Hadir',
          ])>{{ $registration->attendance_status }}</span>
        </td>
        <td>
          <x-row-actions
            :edit="route('event-registrations.edit', $registration)"
            :destroy="route('event-registrations.destroy', $registration)"
            confirm="Hapus registrasi ini?"
          />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="6" class="table-empty">Belum ada data registrasi event.</td>
      </tr>
    @endforelse
  </x-table-card>
@endsection
