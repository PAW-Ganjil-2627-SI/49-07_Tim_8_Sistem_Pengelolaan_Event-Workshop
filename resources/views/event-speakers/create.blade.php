@extends('layouts.app')

@section('title', 'Tambah Event Speaker')

@section('content')
  <x-page-header
    title="Tambah Pembicara Event"
    subtitle="Tugaskan pembicara ke event dan modul silabusnya."
    :back="route('event-speakers.index')"
  />

  <form action="{{ route('event-speakers.store') }}" method="POST" class="form-card form-narrow">
    @csrf

    <x-form.event-select :events="$events" />
    <x-form.select name="speaker_id" label="Pembicara" required>
      <option value="">Pilih pembicara</option>
      @foreach ($speakers as $speaker)
        <option value="{{ $speaker->id }}" @selected(old('speaker_id') == $speaker->id)>
          {{ $speaker->name }} ({{ $speaker->institution }})
        </option>
      @endforeach
    </x-form.select>
    <x-form.select name="syllabus_id" label="Modul Silabus" help="Hanya menampilkan modul dari event yang dipilih.">
      <option value="">Tidak terkait modul tertentu</option>
      @foreach ($syllabuses as $syllabus)
        <option value="{{ $syllabus->id }}" data-event-id="{{ $syllabus->event_id }}" @selected(old('syllabus_id') == $syllabus->id)>
          Modul {{ $syllabus->module_number }}: {{ $syllabus->title }}
        </option>
      @endforeach
    </x-form.select>
    <x-form.input name="role_topic" label="Peran / Topik" maxlength="150" placeholder="Contoh: Keynote Speaker / Pemateri Modul 1" />

    <x-form.actions :cancel="route('event-speakers.index')" submit="Simpan Pembicara Event" />
  </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const eventSelect = document.getElementById('event_id');
    const syllabusSelect = document.getElementById('syllabus_id');

    if (!eventSelect || !syllabusSelect || syllabusSelect.tagName !== 'SELECT') return;

    const filterSyllabuses = () => {
        const selectedEventId = eventSelect.value;
        let currentSelectionValid = syllabusSelect.value === '';

        Array.from(syllabusSelect.options).forEach((opt) => {
            if (!opt.value) {
                opt.hidden = false;
                opt.disabled = false;
                return;
            }
            const matches = selectedEventId !== '' && opt.dataset.eventId === selectedEventId;
            opt.hidden = !matches;
            opt.disabled = !matches;
            if (matches && opt.value === syllabusSelect.value) {
                currentSelectionValid = true;
            }
        });

        if (!currentSelectionValid) {
            syllabusSelect.value = '';
        }
    };

    eventSelect.addEventListener('change', filterSyllabuses);
    filterSyllabuses();
});
</script>
@endpush
