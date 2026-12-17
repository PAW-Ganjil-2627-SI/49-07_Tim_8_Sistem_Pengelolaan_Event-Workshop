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
        <td colspan="5" class="table-empty">Belum ada data speaker.</td>
      </tr>
    @endforelse
  </x-table-card>
@endsection
