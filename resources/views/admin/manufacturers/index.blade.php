<x-admin-layout title="Производители">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Производители</h1>
        <a href="{{ route('admin.manufacturers.create') }}" class="btn btn-primary">+ Нов производител</a>
    </div>

    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>Име</th>
                <th>Основан</th>
                <th>Брой модели</th>
                <th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($manufacturers as $manufacturer)
                <tr>
                    <td>{{ $manufacturer->name }}</td>
                    <td>{{ $manufacturer->founded_year }}</td>
                    <td>{{ $manufacturer->car_models_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.manufacturers.edit', $manufacturer) }}"
                            class="btn btn-sm btn-outline-primary">Редактирай</a>

                        <form method="POST" action="{{ route('admin.manufacturers.destroy', $manufacturer) }}"
                            class="d-inline"
                            onsubmit="return confirm('Сигурни ли сте? Ще бъдат изтрити и всички модели и автомобили на този производител.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Изтрий</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-muted">Няма добавени производители.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $manufacturers->links() }}
</x-admin-layout>
