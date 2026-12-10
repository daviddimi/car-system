<x-layout title="Начало">
    <h1 class="mb-4">Последно добавени автомобили</h1>

    <div class="row">
        @forelse ($latestCars as $car)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if ($car->image)
                       <img src="{{ asset('storage/' . $car->image) }}" class="card-img-top" alt="{{ $car->carModel->name }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ $car->carModel->manufacturer->name }} {{ $car->carModel->name }}
                        </h5>
                        <p class="card-text">
                            Година: {{ $car->year }}<br>
                            Километри: {{ number_format($car->mileage, 0, ',', ' ') }} км
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Все още няма добавени автомобили.</p>
        @endforelse
    </div>
</x-layout>