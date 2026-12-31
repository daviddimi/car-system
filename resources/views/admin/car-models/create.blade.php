<x-admin-layout title="Нов модел">
    <h1 class="mb-4">Нов модел</h1>

    <div class="card card-body">
        <form method="POST" action="{{ route('admin.car-models.store') }}">
            @csrf

            @include('admin.car-models._form')

            <button type="submit" class="btn btn-primary">Запази</button>
            <a href="{{ route('admin.car-models.index') }}" class="btn btn-outline-secondary">Отказ</a>
        </form>
    </div>
</x-admin-layout>
