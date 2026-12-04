@extends('layouts.app')

@section('title', 'Edit Registrasi Event')

@section('content')
    @php
        $item = $eventRegistration ?? $registration;
    @endphp

    <h2>Edit Registrasi: {{ $item->registration_code }}</h2>

    <p><a href="{{ route('event-registrations.index') }}">&larr; Kembali ke Daftar Registrasi</a></p>

    <form action="{{ route('event-registrations.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="event_id">Event:</label><br>
            @if(isset($events) && count($events) > 0)
                <select id="event_id" name="event_id" required>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id', $item->event_id) == $event->id ? 'selected' : '' }}>
                            {{ $event->title }} (ID: {{ $event->id }})
                        </option>
                    @endforeach
                </select>
            @else
                <input type="number" id="event_id" name="event_id" value="{{ old('event_id', $item->event_id) }}" required placeholder="ID Event">
            @endif
            @error('event_id')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="ticket_tier_id">Kategori Tiket (Ticket Tier):</label><br>
            @if(isset($ticketTiers) && count($ticketTiers) > 0)
                <select id="ticket_tier_id" name="ticket_tier_id" required>
                    <option value="">-- Pilih Kategori Tiket --</option>
                    @foreach($ticketTiers as $tier)
                        <option value="{{ $tier->id }}" data-event-id="{{ $tier->event_id }}" {{ old('ticket_tier_id', $item->ticket_tier_id) == $tier->id ? 'selected' : '' }}>
                            {{ $tier->tier_name }} - Rp {{ number_format($tier->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                <small id="ticket_tier_hint" style="display:block; color: #64748b; margin-top: 4px;"></small>
            @else
                <input type="number" id="ticket_tier_id" name="ticket_tier_id" value="{{ old('ticket_tier_id', $item->ticket_tier_id) }}" required placeholder="ID Ticket Tier">
            @endif
            @error('ticket_tier_id')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="attendee_id">Peserta (Attendee):</label><br>
            @if(isset($attendees) && count($attendees) > 0)
                <select id="attendee_id" name="attendee_id" required>
                    @foreach($attendees as $att)
                        <option value="{{ $att->id }}" {{ old('attendee_id', $item->attendee_id) == $att->id ? 'selected' : '' }}>
                            {{ $att->full_name }} ({{ $att->email }})
                        </option>
                    @endforeach
                </select>
            @else
                <input type="number" id="attendee_id" name="attendee_id" value="{{ old('attendee_id', $item->attendee_id) }}" required placeholder="ID Peserta">
            @endif
            @error('attendee_id')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="registration_code">Kode Registrasi:</label><br>
            <input type="text" id="registration_code" name="registration_code" maxlength="50" value="{{ old('registration_code', $item->registration_code) }}" required>
            @error('registration_code')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="qr_code_hash">QR Code Hash:</label><br>
            <input type="text" id="qr_code_hash" name="qr_code_hash" maxlength="255" value="{{ old('qr_code_hash', $item->qr_code_hash) }}" required>
            @error('qr_code_hash')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="payment_status">Status Pembayaran:</label><br>
            <select id="payment_status" name="payment_status">
                <option value="Pending" {{ old('payment_status', $item->payment_status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Paid" {{ old('payment_status', $item->payment_status) == 'Paid' ? 'selected' : '' }}>Paid</option>
                <option value="Cancelled" {{ old('payment_status', $item->payment_status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            @error('payment_status')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="attendance_status">Status Kehadiran:</label><br>
            <select id="attendance_status" name="attendance_status">
                <option value="Belum Hadir" {{ old('attendance_status', $item->attendance_status) == 'Belum Hadir' ? 'selected' : '' }}>Belum Hadir</option>
                <option value="Hadir" {{ old('attendance_status', $item->attendance_status) == 'Hadir' ? 'selected' : '' }}>Hadir</option>
            </select>
            @error('attendance_status')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <button type="submit">Perbarui Registrasi</button>
            <a href="{{ route('event-registrations.index') }}">Batal</a>
        </div>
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
