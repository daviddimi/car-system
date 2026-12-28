<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CarModelController extends Controller
{
    public function index()
    {
        $carModels = CarModel::with('manufacturer')->withCount('cars')->orderBy('name')->paginate(10);

        return view('admin.car-models.index', compact('carModels'));
    }

    public function create()
    {
        $manufacturers = Manufacturer::orderBy('name')->get();

        return view('admin.car-models.create', compact('manufacturers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'manufacturer_id' => ['required', 'exists:manufacturers,id'],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('car_models', 'name')->where('manufacturer_id', $request->input('manufacturer_id')),
            ],
        ]);

        CarModel::create($validated);

        return redirect()->route('admin.car-models.index')
            ->with('success', 'Моделът е добавен успешно.');
    }

    public function edit(CarModel $carModel)
    {
        $manufacturers = Manufacturer::orderBy('name')->get();

        return view('admin.car-models.edit', compact('carModel', 'manufacturers'));
    }

    public function update(Request $request, CarModel $carModel)
    {
        $validated = $request->validate([
            'manufacturer_id' => ['required', 'exists:manufacturers,id'],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('car_models', 'name')
                    ->where('manufacturer_id', $request->input('manufacturer_id'))
                    ->ignore($carModel),
            ],
        ]);

        $carModel->update($validated);

        return redirect()->route('admin.car-models.index')
            ->with('success', 'Моделът е обновен успешно.');
    }

    public function destroy(CarModel $carModel)
    {
        foreach ($carModel->cars as $car) {
            if ($car->image) {
                Storage::disk('public')->delete($car->image);
            }
        }

        $carModel->delete();

        return redirect()->route('admin.car-models.index')
            ->with('success', 'Моделът е изтрит успешно.');
    }
}
