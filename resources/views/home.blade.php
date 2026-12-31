<x-layout title="Начало">
        <x-slot:hero>
        <section class="hero">
            <div class="container">
                <h1>Намерете автомобил по марка, модел и година</h1>
                <a href="{{ route('cars.index') }}" class="btn btn-primary btn-lg mt-3">Към търсенето</a>
            </div>
        </section>
    </x-slot:hero>

    <h2 class="mb-4">Последно добавени автомобили</h2>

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