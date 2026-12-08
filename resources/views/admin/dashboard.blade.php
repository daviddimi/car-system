<x-layout title="Админ панел">
    <h1 class="mb-4">Админ панел</h1>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Производители</h5>
                    <p class="display-6 mb-0">{{ $manufacturersCount }}</p>
                    <a href="{{ route('admin.manufacturers.index') }}" class="stretched-link text-white"></a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5 class="card-title">Модели</h5>
                    <p class="display-6 mb-0">{{ $carModelsCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-info">
                <div class="card-body">
                    <h5 class="card-title">Автомобили</h5>
                    <p class="display-6 mb-0">{{ $carsCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Потребители</h5>
                    <p class="display-6 mb-0">{{ $usersCount }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layout>