@extends('layouts.app')

@section('title', 'Tambah Registrasi Event')

@section('content')
  <x-page-header
    title="Tambah Registrasi"
    subtitle="Daftarkan peserta ke event dan kategori tiketnya."
    :back="route('event-registrations.index')"
  />

  <form action="{{ route('event-registrations.store') }}" method="POST" class="form-card form-narrow">
    @csrf

    <x-form.event-select :events="$events" />
    <x-form.select name="ticket_tier_id" label="Kategori Tiket" required>
      <option value="">Pilih kategori tiket</option>
      @foreach ($ticketTiers as $tier)
        <option value="{{ $tier->id }}" data-event-id="{{ $tier->event_id }}" @selected(old('ticket_tier_id') == $tier->id)>
          {{ $tier->tier_name }} - {{ $tier->formatted_price }}
        </option>
      @endforeach
    </x-form.select>
    <div id="ticket_tier_hint" class="form-help" style="margin: -14px 0 20px;"></div>
    <x-form.select name="attendee_id" label="Peserta" required>
      <option value="">Pilih peserta</option>
      @foreach ($attendees as $attendee)
        <option value="{{ $attendee->id }}" @selected(old('attendee_id') == $attendee->id)>
          {{ $attendee->full_name }} ({{ $attendee->email }})
        </option>
      @endforeach
    </x-form.select>

    <div class="form-row">
      <x-form.input name="registration_code" label="Kode Registrasi" :value="'REG-' . strtoupper(Str::random(8))" maxlength="50" required />
      <x-form.input name="qr_code_hash" label="QR Code Hash" :value="Str::random(32)" maxlength="255" required />
      <x-form.select name="payment_status" label="Status Pembayaran" required>
        @foreach (['Pending', 'Paid', 'Cancelled'] as $status)
          <option value="{{ $status }}" @selected(old('payment_status') === $status)>{{ $status }}</option>
        @endforeach
      </x-form.select>
      <x-form.select name="attendance_status" label="Status Kehadiran" required>
        @foreach (['Belum Hadir', 'Hadir'] as $status)
          <option value="{{ $status }}" @selected(old('attendance_status') === $status)>{{ $status }}</option>
        @endforeach
      </x-form.select>
    </div>

    <x-form.actions :cancel="route('event-registrations.index')" submit="Simpan Registrasi" />
  </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const eventSelect = document.getElementById('event_id');
    const tierSelect = document.getElementById('ticket_tier_id');
    const hint = document.getElementById('ticket_tier_hint');

    if (!eventSelect || !tierSelect || tierSelect.tagName !== 'SELECT') return;

    const filterTiers = () => {
        const selectedEventId = eventSelect.value;
        let visibleCount = 0;
        let currentSelectionValid = false;

        Array.from(tierSelect.options).forEach((opt) => {
            if (!opt.value) {
                opt.hidden = false;
                opt.disabled = false;
                return;
            }
            const matches = selectedEventId !== '' && opt.dataset.eventId === selectedEventId;
            opt.hidden = !matches;
            opt.disabled = !matches;
            if (matches) {
                visibleCount++;
                if (opt.value === tierSelect.value) {
                    currentSelectionValid = true;
                }
            }
        });

        if (!currentSelectionValid) {
            tierSelect.value = '';
        }

        if (hint) {
            if (!selectedEventId) {
                hint.textContent = 'Pilih event terlebih dahulu untuk menampilkan kategori tiket yang sesuai.';
            } else if (visibleCount === 0) {
                hint.textContent = 'Event ini belum memiliki kategori tiket.';
            } else {
                hint.textContent = visibleCount + ' kategori tiket tersedia untuk event ini.';
            }
        }
    };

    eventSelect.addEventListener('change', filterTiers);
    filterTiers();
});
</script>
@endpush
