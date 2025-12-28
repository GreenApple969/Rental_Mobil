<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index(Car $car)
    {
        return view('Frontend.booking', compact('car'));
    }

    /**
     * Menyimpan data booking ke database
     */
    public function store(Request $request, Car $car)
    {
        // 1. Validasi input tanggal
        $request->validate([
            'tgl_mulai' => 'required|date|after_or_equal:today',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
        ]);

        // 2. Logika menghitung selisih hari (durasi sewa)
        $mulai = new \DateTime($request->tgl_mulai);
        $selesai = new \DateTime($request->tgl_selesai);
        $durasi = $mulai->diff($selesai)->days;
        
        // Jika user pilih tanggal yang sama, hitung 1 hari
        if ($durasi == 0) { $durasi = 1; }

        // 3. Hitung total harga (Harga mobil x jumlah hari)
        $total_harga = $durasi * $car->price;

        // 4. Simpan ke tabel bookings
        Booking::create([
            'user_id'     => Auth::id(),
            'car_id'      => $car->id,
            'tgl_mulai'   => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
            'total_harga' => $total_harga,
            'status'      => 'pending' // Status awal saat dipesan
        ]);

        // 5. Kembali ke beranda dengan pesan sukses
        return redirect()->route('homepage')->with('success', 'Pesanan Anda berhasil dikirim! Silakan tunggu konfirmasi admin.');
    }

    public function myBooking()
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $bookings = Booking::where('user_id', auth()->id())
        ->with('car')
        ->latest()
        ->get();

    return view('Frontend.my_booking', compact('bookings'));
}
}