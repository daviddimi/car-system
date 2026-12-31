<x-admin-layout title="Админ панел">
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
                    <a href="{{ route('admin.car-models.index') }}" class="stretched-link text-white"></a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-info">
                <div class="card-body">
                    <h5 class="card-title">Автомобили</h5>
                    <p class="display-6 mb-0">{{ $carsCount }}</p>
                    <a href="{{ route('admin.cars.index') }}" class="stretched-link text-white"></a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Потребители</h5>
                    <p class="display-6 mb-0">{{ $usersCount }}</p>
                    <a href="{{ route('admin.users.index') }}" class="stretched-link text-white"></a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
