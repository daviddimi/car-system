<x-admin-layout title="Нов производител">
    <h1 class="mb-4">Нов производител</h1>

    <div class="card card-body">
        <form method="POST" action="{{ route('admin.manufacturers.store') }}">
            @csrf

            @include('admin.manufacturers._form')

            <button type="submit" class="btn btn-primary">Запази</button>
            <a href="{{ route('admin.manufacturers.index') }}" class="btn btn-outline-secondary">Отказ</a>
        </form>
    </div>
</x-admin-layout>
