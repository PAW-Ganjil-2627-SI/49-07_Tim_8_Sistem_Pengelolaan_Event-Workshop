@extends('layouts.app')

@section('title', 'Daftar Attendees / Peserta')

@section('content')
  <x-page-header
    title="Data Peserta"
    subtitle="Kelola data diri peserta yang dapat didaftarkan ke event."
    :create="route('attendees.create')"
    create-label="Tambah Peserta"
  />

  <x-table-card :items="$attendees">
    <x-slot:head>
      <th>Nama Lengkap</th>
      <th>Nomor Telepon</th>
      <th>Institusi</th>
      <th style="text-align: center;">Aksi</th>
    </x-slot:head>

    @forelse ($attendees as $attendee)
      <tr>
        <td>
          <div class="cell-title">{{ $attendee->full_name }}</div>
          <div class="cell-sub">{{ $attendee->email }}</div>
        </td>
        <td>{{ $attendee->phone ?? '-' }}</td>
        <td>{{ $attendee->institution ?? '-' }}</td>
        <td>
          <x-row-actions
            :edit="route('attendees.edit', $attendee)"
            :destroy="route('attendees.destroy', $attendee)"
            confirm="Hapus peserta ini beserta seluruh registrasinya?"
          />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="4" class="table-empty">Belum ada data peserta.</td>
      </tr>
    @endforelse
  </x-table-card>
@endsection
