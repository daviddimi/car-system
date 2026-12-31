<x-admin-layout title="Модели">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Модели</h1>
        <a href="{{ route('admin.car-models.create') }}" class="btn btn-primary">+ Нов модел</a>
    </div>

    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>Модел</th>
                <th>Производител</th>
                <th>Брой автомобили</th>
                <th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($carModels as $carModel)
                <tr>
                    <td>{{ $carModel->name }}</td>
                    <td>{{ $carModel->manufacturer->name }}</td>
                    <td>{{ $carModel->cars_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.car-models.edit', $carModel) }}"
                            class="btn btn-sm btn-outline-primary">Редактирай</a>

                        <form method="POST" action="{{ route('admin.car-models.destroy', $carModel) }}"
                            class="d-inline"
                            onsubmit="return confirm('Сигурни ли сте? Ще бъдат изтрити и всички автомобили от този модел.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Изтрий</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-muted">Няма добавени модели.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $carModels->links() }}
</x-admin-layout>
