@extends('layouts.app')

@section('title', 'Tambah Attendee / Peserta')

@section('content')
    <h2>Tambah Attendee / Peserta Baru</h2>

    <p><a href="{{ route('attendees.index') }}">&larr; Kembali ke Daftar Attendees / Peserta</a></p>

    <form action="{{ route('attendees.store') }}" method="POST">
        @csrf

        <div>
            <label for="full_name">Nama Lengkap:</label><br>
            <input type="text" id="full_name" name="full_name" maxlength="150" value="{{ old('full_name') }}" required>
            @error('full_name')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="email">Alamat Email:</label><br>
            <input type="email" id="email" name="email" maxlength="150" value="{{ old('email') }}" required>
            @error('email')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="phone">Nomor Telepon (Opsional):</label><br>
            <input type="text" id="phone" name="phone" maxlength="25" value="{{ old('phone') }}">
            @error('phone')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <label for="institution">Institusi / Instansi (Opsional):</label><br>
            <input type="text" id="institution" name="institution" maxlength="150" value="{{ old('institution') }}">
            @error('institution')
                <br><small>{{ $message }}</small>
            @enderror
        </div>
        <br>

        <div>
            <button type="submit">Simpan Peserta</button>
            <a href="{{ route('attendees.index') }}">Batal</a>
        </div>
    </form>
@endsection
