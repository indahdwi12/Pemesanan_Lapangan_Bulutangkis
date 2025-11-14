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

    .header-title {
        text-align: center;
        padding: 20px 0;
        font-size: 36px;
        font-weight: bold;
    }

    .gallery {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .gallery img {
        width: 380px;
        height: 260px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .btn-add {
        display: block;
        width: fit-content;
        margin: 0 auto 25px auto;
        background: #0b6623;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 16px;
        text-decoration: none;
    }

    .booking-table {
        width: 95%;
        margin: 0 auto 40px auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        color: black;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        text-align: center;
    }

    th {
        background: #f2f2f2;
    }
</style>

{{-- TITLE UTAMA (TIDAK DOUBLE LAGI) --}}
<h1 class="header-title">Sistem Pemesanan Lapangan Bulutangkis</h1>

{{-- GALERI GAMBAR --}}
<div class="gallery">
    <img src="{{ asset('images/raket1.jpg') }}" alt="Gambar 1">
    <img src="{{ asset('images/raket2.jpg') }}" alt="Gambar 2">
    <img src="{{ asset('images/smash1.png') }}" alt="Gambar 3">  {{-- ← SUDAH BENAR --}}
</div>


{{-- TOMBOL TAMBAH BOOKING --}}
<a href="{{ route('booking.create') }}" class="btn-add">+ Tambah Booking</a>

{{-- TABEL BOOKING --}}
@if(isset($booking) && count($booking) > 0)
<div class="booking-table">
    <table>
        <thead>
            <tr>
                <th>Nama Pemesan</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($booking as $item)
            <tr>
                <td>{{ $item->nama_pemesan }}</td>
                <td>{{ $item->lapangan->nama_lapangan }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->jam_mulai }}</td>
                <td>{{ $item->jam_selesai }}</td>
                <td>
    <a href="{{ route('booking.edit', $item->id) }}">Edit</a> |
    <a href="{{ route('booking.delete', $item->id) }}" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
</td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

@endsection
