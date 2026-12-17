@extends('layouts.app')

@section('title', 'Daftar Event Syllabuses')

@section('content')
  <x-page-header
    title="Silabus Event"
    subtitle="Susun modul materi untuk setiap event."
    :create="route('event-syllabuses.create')"
    create-label="Tambah Silabus"
  />

  <x-filter-bar :action="route('event-syllabuses.index')">
    <x-filter-select name="event_id" label="Event" :options="$events->pluck('title', 'id')" />
  </x-filter-bar>

  <x-table-card :items="$syllabuses">
    <x-slot:head>
      <th class="num">Modul</th>
      <th>Judul Modul</th>
      <th>Event</th>
      <th class="num">Durasi</th>
      <th style="text-align: center;">Aksi</th>
    </x-slot:head>

    @forelse ($syllabuses as $syllabus)
      <tr>
        <td class="num">{{ $syllabus->module_number }}</td>
        <td>
          <div class="cell-title">{{ $syllabus->title }}</div>
          <div class="cell-sub">{{ $syllabus->description ?? '-' }}</div>
        </td>
        <td>{{ $syllabus->event->title ?? 'Event #' . $syllabus->event_id }}</td>
        <td class="num">{{ $syllabus->duration }} menit</td>
        <td>
          <x-row-actions
            :edit="route('event-syllabuses.edit', $syllabus)"
            :destroy="route('event-syllabuses.destroy', $syllabus)"
            confirm="Hapus modul silabus ini?"
          />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="5" class="table-empty">Belum ada data silabus.</td>
      </tr>
    @endforelse
  </x-table-card>
@endsection
