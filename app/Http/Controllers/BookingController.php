<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $booking = Booking::with('lapangan')->get();
        return view('booking.index', compact('booking'));
    }

    public function create()
    {
        $lapangan = Lapangan::all();
        return view('booking.create', compact('lapangan'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'nama_pemesan' => 'required',
            'lapangan_id' => 'required',
            'tanggal' => 'required',
            'jam_mulai' => 'required', // ← diperbaiki
        ]);

        // value jam_mulai = "08:00-11:00"
        $jam = explode('-', $req->jam_mulai);

        $booking = Booking::create([
            'nama_pemesan' => $req->nama_pemesan,
            'lapangan_id'  => $req->lapangan_id,
            'tanggal'      => $req->tanggal,
            'jam_mulai'    => $jam[0],
            'jam_selesai'  => $jam[1],
        ]);

        return redirect()->route('booking.show', $booking->id)
            ->with('success', 'Booking berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $lapangan = Lapangan::all();
        return view('booking.edit', compact('booking', 'lapangan'));
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'nama_pemesan' => 'required',
            'lapangan_id' => 'required',
            'tanggal' => 'required',
            'jam_mulai' => 'required',
        ]);

        $jam = explode('-', $req->jam_mulai);

        $booking = Booking::findOrFail($id);

        $booking->update([
            'nama_pemesan' => $req->nama_pemesan,
            'lapangan_id'  => $req->lapangan_id,
            'tanggal'      => $req->tanggal,
            'jam_mulai'    => $jam[0],
            'jam_selesai'  => $jam[1],
        ]);

        return redirect('/booking')->with('success', 'Booking berhasil diupdate!');
    }

    public function show($id)
    {
        $booking = Booking::with('lapangan')->findOrFail($id);
        return view('booking.show', compact('booking'));
    }

    public function delete($id)
    {
        Booking::findOrFail($id)->delete();
        return redirect('/booking')->with('success', 'Booking berhasil dihapus!');
    }
}
