@extends('layouts.app')

@section('title', 'Daftar Event Speakers')

@section('content')
  <x-page-header
    title="Pembicara Event"
    subtitle="Hubungkan pembicara dengan event dan modul silabus yang dibawakan."
    :create="route('event-speakers.create')"
    create-label="Tambah Pembicara Event"
  />

  <x-filter-bar :action="route('event-speakers.index')">
    <x-filter-select name="event_id" label="Event" :options="$events->pluck('title', 'id')" />
  </x-filter-bar>

  <x-table-card :items="$eventSpeakers">
    <x-slot:head>
      <th>Pembicara</th>
      <th>Event</th>
      <th>Modul Silabus</th>
      <th>Peran / Topik</th>
      <th style="text-align: center;">Aksi</th>
    </x-slot:head>

    @forelse ($eventSpeakers as $eventSpeaker)
      <tr>
        <td class="cell-title">{{ $eventSpeaker->speaker->name ?? 'Speaker #' . $eventSpeaker->speaker_id }}</td>
        <td>{{ $eventSpeaker->event->title ?? 'Event #' . $eventSpeaker->event_id }}</td>
        <td>{{ $eventSpeaker->syllabus->title ?? '-' }}</td>
        <td>{{ $eventSpeaker->role_topic ?? '-' }}</td>
        <td>
          <x-row-actions
            :edit="route('event-speakers.edit', $eventSpeaker)"
            :destroy="route('event-speakers.destroy', $eventSpeaker)"
            confirm="Hapus pembicara ini dari event?"
          />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="5" class="table-empty">Belum ada data pembicara event.</td>
      </tr>
    @endforelse
  </x-table-card>
@endsection
