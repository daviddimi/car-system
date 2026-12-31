<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CarController extends Controller
{
    // Request $request съдържа данните от формите, напр. ?year=2020 в URL-а
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'year' => ['nullable', 'integer', 'min:1886', 'max:'.date('Y')],
            'manufacturer_id' => ['nullable', 'integer', 'exists:manufacturers,id'],
            'car_model_id' => ['nullable', 'integer', 'exists:car_models,id'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('cars.index')->withErrors($validator);
        }

        // проверява дали избраният модел е на избрания производител
        if ($request->filled('manufacturer_id') && $request->filled('car_model_id')) {
            $belongs = CarModel::where('id', $request->input('car_model_id'))
                ->where('manufacturer_id', $request->input('manufacturer_id'))
                ->exists();

            if (! $belongs) {
                return redirect()->route('cars.index')
                    ->withErrors(['car_model_id' => 'Избраният модел не е на този производител.']);
            }
        }

        // започва търссенето но не го извършва
        $query = Car::with('carModel.manufacturer');

        // true ако полето е попълнено и не е празно
        if ($request->filled('year')) {
            // задава условие както в SQL: WHERE year = 2020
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
        // paginate(9) приказва по 9 на една страница с линкове за следващата
        // а withQueryString() ни запазва филтера когато меняме страниците
        $cars = $query->latest()->paginate(9)->withQueryString();

        $manufacturers = Manufacturer::orderBy('name')->get();
        $carModels = CarModel::with('manufacturer')->orderBy('name')->get();

        // compact е съкратено от ['cars' => $cars, ...]
        return view('cars.index', compact('cars', 'manufacturers', 'carModels'));

    }
    
    // Laravel намира автомобила по id от URL-а, ако го няма връща 404
    public function show(Car $car)
    {
        $car->load('carModel.manufacturer');

        return view('cars.show', compact('car'));
    }
}
