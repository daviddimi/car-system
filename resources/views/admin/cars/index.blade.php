<x-admin-layout title="Автомобили">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Автомобили</h1>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">+ Нов автомобил</a>
    </div>

    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>Снимка</th>
                <th>Производител</th>
                <th>Модел</th>
                <th>Година</th>
                <th>Километри</th>
                <th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cars as $car)
                <tr>
                    <td>
                        @if ($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" alt="" class="rounded"
                                style="width: 80px; height: 55px; object-fit: cover;">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>{{ $car->carModel->manufacturer->name }}</td>
                    <td>{{ $car->carModel->name }}</td>
                    <td>{{ $car->year }}</td>
                    <td>{{ number_format($car->mileage, 0, ',', ' ') }} км</td>
                    <td class="text-end">
                        <a href="{{ route('admin.cars.edit', $car) }}"
                            class="btn btn-sm btn-outline-primary">Редактирай</a>

                        <form method="POST" action="{{ route('admin.cars.destroy', $car) }}" class="d-inline"
                            onsubmit="return confirm('Сигурни ли сте, че искате да изтриете този автомобил?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Изтрий</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-muted">Няма добавени автомобили.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $cars->links() }}
</x-admin-layout>
