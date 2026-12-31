<x-admin-layout title="Потребители">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Потребители</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Нов потребител</a>
    </div>

    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>Име</th>
                <th>Имейл</th>
                <th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="text-end">
                        @if ($user->is(auth()->user()))
                            <span class="text-muted">Вашият профил</span>
                        @else
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline"
                                  onsubmit="return confirm('Сигурни ли сте, че искате да изтриете този потребител?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Изтрий</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->links() }}
</x-admin-layout>