<?php

namespace App\Http\Controllers;

use App\Models\Car;

class HomeController extends Controller
{
    public function index()
    {
        $latestCars = Car::with('carModel.manufacturer')->latest()->take(6)->get();

        return view('home', ['latestCars' => $latestCars]);
    }
}
