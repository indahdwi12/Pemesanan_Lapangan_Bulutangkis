@extends('layout')

@section('content')

<style>
    .detail-container {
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
    p {
        font-size: 16px;
        margin-bottom: 8px;
    }
    .back-btn {
        display: block;
        margin-top: 15px;
        text-align: center;
    }
</style>

<div class="detail-container">
    <h2>Detail Booking</h2>

    <p><b>Nama Pemesan:</b> {{ $booking->nama_pemesan }}</p>
    <p><b>Lapangan:</b> {{ $booking->lapangan->nama_lapangan }}</p>
    <p><b>Tanggal:</b> {{ $booking->tanggal }}</p>
    <p><b>Jam Mulai:</b> {{ $booking->jam_mulai }}</p>
    <p><b>Jam Selesai:</b> {{ $booking->jam_selesai }}</p>

    <a href="/booking" class="back-btn">Kembali</a>
</div>

@endsection
