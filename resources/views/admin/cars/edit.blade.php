<x-admin-layout title="Редакция на автомобил">
    <h1 class="mb-4">Редакция: {{ $car->carModel->manufacturer->name }} {{ $car->carModel->name }}
        ({{ $car->year }})</h1>

    <div class="card card-body">
        <form method="POST" action="{{ route('admin.cars.update', $car) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.cars._form')

            <button type="submit" class="btn btn-primary">Запази</button>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Отказ</a>
        </form>
    </div>
</x-admin-layout>
