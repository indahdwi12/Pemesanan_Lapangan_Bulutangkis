@extends('layout')

@section('content')

<style>
    body {
        background: linear-gradient(to bottom right, #1e824c, #2574a9);
        color: white;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .form-container {
        width: 450px;
        background: white;
        color: black;
        margin: 40px auto;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    h2 {
        text-align: center;
        color: #1e824c;
        font-weight: bold;
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .btn-submit {
        width: 100%;
        background: #0b6623;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 8px;
        margin-top: 20px;
        font-size: 16px;
    }

    .back-btn {
        text-align: center;
        display: block;
        margin-top: 10px;
        color: white;
    }
</style>

<div class="form-container">

    <h2>Edit Booking</h2>

    <form action="{{ route('booking.update', $booking->id) }}" method="POST">
        @csrf

        <label>Nama Pemesan</label>
        <input type="text" name="nama_pemesan" value="{{ $booking->nama_pemesan }}" required>

        <label>Pilih Lapangan</label>
        <select name="lapangan_id" required>
            <option value="" disabled>-- Pilih Lapangan --</option>
            @foreach ($lapangan as $l)
                <option value="{{ $l->id }}" {{ $booking->lapangan_id == $l->id ? 'selected' : '' }}>
                    {{ $l->nama_lapangan }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Main</label>
        <input type="date" name="tanggal" value="{{ $booking->tanggal }}" required>

        <label>Jam Main (3 Jam / Main)</label>
        <select name="jam_mulai" required>
            <option value="" disabled>-- Pilih Jam --</option>

            <option value="08:00-11:00" {{ $booking->jam_mulai == '08:00' ? 'selected' : '' }}>
                08:00 - 11:00 Pagi
            </option>

            <option value="11:00-14:00" {{ $booking->jam_mulai == '11:00' ? 'selected' : '' }}>
                11:00 - 14:00 Siang
            </option>

            <option value="14:00-17:00" {{ $booking->jam_mulai == '14:00' ? 'selected' : '' }}>
                14:00 - 17:00 Sore
            </option>

            <option value="17:00-20:00" {{ $booking->jam_mulai == '17:00' ? 'selected' : '' }}>
                17:00 - 20:00 Malam
            </option>

            <option value="20:00-23:00" {{ $booking->jam_mulai == '20:00' ? 'selected' : '' }}>
                20:00 - 23:00 Malam
            </option>
        </select>

        <button class="btn-submit">UPDATE</button>

        <a href="/booking" class="back-btn">Kembali</a>
    </form>
</div>

@endsection
