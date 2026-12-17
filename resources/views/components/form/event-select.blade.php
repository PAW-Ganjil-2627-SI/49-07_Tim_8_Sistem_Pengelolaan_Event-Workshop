{{-- Pilihan event. $events sudah dibatasi sesuai pemilik oleh EventOwnerScope. --}}
@props(['events', 'value' => null])

<x-form.select name="event_id" label="Event" required>
  <option value="">Pilih event</option>
  @foreach ($events as $event)
    <option value="{{ $event->id }}" @selected(old('event_id', $value) == $event->id)>{{ $event->title }}</option>
  @endforeach
</x-form.select>

@if ($events->isEmpty())
  <div class="alert alert-warning">
    <div>Anda belum punya event. <a href="{{ route('events.create') }}" style="font-weight: 600; text-decoration: underline;">Buat event</a> terlebih dahulu.</div>
  </div>
@endif
