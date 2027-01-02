@extends('layouts.app')

@section('title', 'Daftar Speaker')

@section('content')
  <x-page-header
    title="Data Pembicara"
    subtitle="Kelola profil pembicara yang dapat ditugaskan ke event."
    :create="route('speakers.create')"
    create-label="Tambah Speaker"
  />

  <x-table-card :items="$speakers">
    <x-slot:head>
      <th>Nama</th>
      <th>Keahlian</th>
      <th>Institusi</th>
      <th>Event Langganan</th>
      <th>Bio</th>
      <th style="text-align: center;">Aksi</th>
    </x-slot:head>

    @forelse ($speakers as $speaker)
      <tr>
        <td>
          <div class="cell-title">{{ $speaker->name }}</div>
          <div class="cell-sub">{{ $speaker->email }}</div>
        </td>
        <td>{{ $speaker->expertise }}</td>
        <td>{{ $speaker->institution }}</td>
        <td>{{ $speaker->frequentEvent?->title ?? '-' }}</td>
        <td>{{ Str::limit($speaker->bio ?? '-', 50) }}</td>
        <td>
          <x-row-actions
            :edit="route('speakers.edit', $speaker)"
            :destroy="route('speakers.destroy', $speaker)"
            confirm="Hapus speaker ini beserta penugasannya di event?"
          />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="6" class="table-empty">Belum ada data speaker.</td>
      </tr>
    @endforelse
  </x-table-card>

  <div class="page-header" style="margin-top: 32px; margin-bottom: 16px;">
    <div>
      <h2 class="page-title" style="font-size: 1.25rem;">Jumlah Speaker Langganan per Event</h2>
      <p class="page-subtitle">Daftar seluruh event beserta jumlah speaker yang terhubung, termasuk yang masih nol.</p>
    </div>
  </div>

  <div class="table-card">
    <div class="table-responsive">
      <table class="custom-table">
        <thead>
          <tr>
            <th>Event</th>
            <th>Kategori</th>
            <th>Status</th>
            <th class="num">Jumlah Speaker</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($events as $event)
            <tr>
              <td>
                <div class="cell-title">{{ $event->title }}</div>
                <div class="cell-sub">{{ $event->event_code }}</div>
              </td>
              <td>{{ $event->category }}</td>
              <td>
                @php
                  $statusClass = match($event->status) {
                    'Published' => 'badge-success',
                    'Draft' => 'badge-warning',
                    default => 'badge-neutral',
                  };
                @endphp
                <span class="badge {{ $statusClass }}">{{ $event->status }}</span>
              </td>
              <td class="num">
                <span class="badge {{ $event->frequent_speakers_count > 0 ? 'badge-success' : 'badge-warning' }}">
                  {{ $event->frequent_speakers_count }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="table-empty">Belum ada data event.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
