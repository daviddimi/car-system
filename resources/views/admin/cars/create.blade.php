<x-admin-layout title="Нов автомобил">
    <h1 class="mb-4">Нов автомобил</h1>

    <div class="card card-body">
        <form method="POST" action="{{ route('admin.cars.store') }}" enctype="multipart/form-data">
            @csrf

            @include('admin.cars._form', ['car' => null])

            <button type="submit" class="btn btn-primary">Запази</button>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Отказ</a>
        </form>
    </div>
</x-admin-layout>
