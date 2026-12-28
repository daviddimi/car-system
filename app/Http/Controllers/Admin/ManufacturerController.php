<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ManufacturerController extends Controller
{
    public function index()
    {
        $manufacturers = Manufacturer::withCount('carModels')->orderBy('name')->paginate(10);

        return view('admin.manufacturers.index', compact('manufacturers'));
    }

    public function create()
    {
        return view('admin.manufacturers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:manufacturers,name'],
            'founded_year' => ['required', 'integer', 'min:1800', 'max:'.date('Y')],
        ]);

        Manufacturer::create($validated);

        return redirect()->route('admin.manufacturers.index')
            ->with('success', 'Производителят е добавен успешно.');
    }

    public function edit(Manufacturer $manufacturer)
    {
        return view('admin.manufacturers.edit', compact('manufacturer'));
    }

    public function update(Request $request, Manufacturer $manufacturer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('manufacturers', 'name')->ignore($manufacturer)],
            'founded_year' => ['required', 'integer', 'min:1800', 'max:'.date('Y')],
        ]);

        $manufacturer->update($validated);

        return redirect()->route('admin.manufacturers.index')
            ->with('success', 'Производителят е обновен успешно.');
    }

    public function destroy(Manufacturer $manufacturer)
    {
        foreach ($manufacturer->carModels()->with('cars')->get() as $carModel) {
            foreach ($carModel->cars as $car) {
                if ($car->image) {
                    Storage::disk('public')->delete($car->image);
                }
            }
        }
        $manufacturer->delete();

        return redirect()->route('admin.manufacturers.index')
            ->with('success', 'Производителят е изтрит успешно.');
    }
}
