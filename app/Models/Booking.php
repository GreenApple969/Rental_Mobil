<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // WAJIB: Daftarkan kolom yang boleh diisi
    protected $fillable = [
        'user_id', 
        'car_id', 
        'tgl_mulai', 
        'tgl_selesai', 
        'total_harga', 
        'status'
    ];

    // Relasi ke User
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Mobil
    public function car() {
        return $this->belongsTo(Car::class);
    }
}