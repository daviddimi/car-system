<x-admin-layout title="Редакция на производител">
    <h1 class="mb-4">Редакция: {{ $manufacturer->name }}</h1>

    <div class="card card-body">
        <form method="POST" action="{{ route('admin.manufacturers.update', $manufacturer) }}">
            @csrf
            @method('PUT')

            @include('admin.manufacturers._form')

            <button type="submit" class="btn btn-primary">Запази</button>
            <a href="{{ route('admin.manufacturers.index') }}" class="btn btn-outline-secondary">Отказ</a>
        </form>
    </div>
</x-admin-layout>
