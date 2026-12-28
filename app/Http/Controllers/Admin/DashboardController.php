<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\Manufacturer;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'manufacturersCount' => Manufacturer::count(),
            'carModelsCount' => CarModel::count(),
            'carsCount' => Car::count(),
            'usersCount' => User::count(),
        ]);
    }
}
