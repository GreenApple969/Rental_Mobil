<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Car;
use App\Http\Controllers\Controller;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::paginate(6);
        // DISESUAIKAN: 'Frontend' sesuai folder Anda
        return view('Frontend.car', compact('cars'));
    }

    public function show(Car $car)
    {
        $related_cars = Car::limit(3)->get(); // Limit agar tidak berat
        // DISESUAIKAN: 'Frontend' sesuai folder Anda
        return view('Frontend.detail', compact('car', 'related_cars'));
    }
}