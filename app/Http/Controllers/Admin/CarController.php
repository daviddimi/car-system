<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('carModel.manufacturer')->latest()->paginate(10);

        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        $carModels = CarModel::with('manufacturer')->orderBy('name')->get();

        return view('admin.cars.create', compact('carModels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('cars', 'public');
        }

        Car::create($data);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Автомобилът е добавен успешно.');
    }

    public function edit(Car $car)
    {
        $carModels = CarModel::with('manufacturer')->orderBy('name')->get();

        return view('admin.cars.edit', compact('car', 'carModels'));
    }

    public function update(Request $request, Car $car)
    {
        $data = $request->validate($this->rules());
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($car->image) {
                Storage::disk('public')->delete($car->image);
            }

            $data['image'] = $request->file('image')->store('cars', 'public');
        } elseif ($request->boolean('remove_image') && $car->image) {
            Storage::disk('public')->delete($car->image);
            $data['image'] = null;
        }

        $car->update($data);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Автомобилът е обновен успешно.');
    }

    public function destroy(Car $car)
    {
        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();

        return redirect()->route('admin.cars.index')
            ->with('success', 'Автомобилът е изтрит успешно.');
    }

    private function rules(): array
    {
        return [
            'car_model_id' => ['required', 'exists:car_models,id'],
            'year' => ['required', 'integer', 'min:1886', 'max:'.date('Y')],
            'mileage' => ['required', 'integer', 'min:0', 'max:2000000'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=300,min_height=200,max_width=5000,max_height=5000',
            ],
        ];
    }
}
