<x-layout title="Начало">
    <h1 class="mb-4">Последно добавени автомобили</h1>

    <div class="row">
        @forelse ($latestCars as $car)
            <div class="col-md-4 mb-4">
                <x-car-card :car="$car" />
            </div>
        @empty
            <p class="text-muted">Все още няма добавени автомобили.</p>
        @endforelse
    </div>
</x-layout>