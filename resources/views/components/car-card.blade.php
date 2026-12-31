@props(['car'])

<div class="card car-card h-100 shadow-sm">
    @if ($car->image)
        <img src="{{ asset('storage/' . $car->image) }}" class="card-img-top"
             alt="{{ $car->carModel->manufacturer->name }} {{ $car->carModel->name }}"
             style="height: 200px; object-fit: cover;">
    @else
        <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="height: 200px;">
            Няма снимка
        </div>
    @endif

    <div class="card-body d-flex flex-column">
        <h2 class="card-title h5">
            {{ $car->carModel->manufacturer->name }} {{ $car->carModel->name }}
        </h2>
               <p class="card-text d-flex flex-wrap gap-2">
            <span class="plate">{{ $car->year }}</span>
            <span class="odometer">{{ number_format($car->mileage, 0, ',', ' ') }} км</span>
        </p>
        <a href="{{ route('cars.show', $car) }}" class="btn btn-primary mt-auto">Детайли</a>
    </div>
</div>