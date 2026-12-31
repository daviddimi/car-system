<x-layout title="{{ $car->carModel->manufacturer->name }} {{ $car->carModel->name }}">
    <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary mb-4">Към всички автомобили</a>

    <div class="row g-4">
        <div class="col-md-7">
            @if ($car->image)
                <img src="{{ asset('storage/' . $car->image) }}" class="img-fluid rounded"
                    alt="{{ $car->carModel->manufacturer->name }} {{ $car->carModel->name }}">
            @else
                <div class="bg-light text-muted rounded d-flex align-items-center justify-content-center"
                    style="height: 300px;">
                    Няма снимка
                </div>
            @endif
        </div>

        <div class="col-md-5">
            <h1 class="mb-4">{{ $car->carModel->manufacturer->name }} {{ $car->carModel->name }}</h1>

            <table class="table">
                <tr>
                    <th>Производител</th>
                    <td>{{ $car->carModel->manufacturer->name }}</td>
                </tr>
                <tr>
                    <th>Основан през</th>
                    <td>{{ $car->carModel->manufacturer->founded_year }}</td>
                </tr>
                <tr>
                    <th>Модел</th>
                    <td>{{ $car->carModel->name }}</td>
                </tr>
                <tr>
                    <th>Година</th>
                    <td>{{ $car->year }}</td>
                </tr>
                <tr>
                    <th>Километри</th>
                    <td>{{ number_format($car->mileage, 0, ',', ' ') }} км</td>
                </tr>
            </table>
        </div>
    </div>
</x-layout>
