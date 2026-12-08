<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\Manufacturer;
use Illuminate\Http\Request;

class CarController extends Controller
{
    //Request $request съдържа данните от формите, напр. ?year=2020 в URL-а
    public function index(Request $request)
    {
        //започва търссенето но не го извършва
        $query = Car::with('carModel.manufacturer');

        //true ако полето е попълнено и не е празно
        if ($request->filled('year')) {
            //задава условие както в SQL: WHERE year = 2020
            $query->where('year', $request->input('year'));
        }

        if ($request->filled('car_model_id')) {
            $query->where('car_model_id', $request->input('car_model_id'));
        }

        if ($request->filled('manufacturer_id')) {
            $query->whereHas('carModel', function ($q) use ($request) {
                $q->where('manufacturer_id', $request->input('manufacturer_id'));
            });
        }
        //paginate(9) приказва по 9 на една страница с линкове за следващата
        //а withQueryString() ни запазва филтера когато меняме страниците
        $cars = $query->latest()->paginate(9)->withQueryString();

        $manufacturers = Manufacturer::orderBy('name')->get();
        $carModels = CarModel::with('manufacturer')->orderBy('name')->get();

        //compact е съкратено от ['cars' => $cars, ...]
        return view('cars.index', compact('cars', 'manufacturers', 'carModels'));
    }
}