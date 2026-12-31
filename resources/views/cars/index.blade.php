<x-layout title="Автомобили">
    <h1 class="mb-4">Търсене на автомобили</h1>

    <!-- GET филтрите отиват в URL-a -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="GET" action="{{ route('cars.index') }}" class="card card-body mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label for="manufacturer_id" class="form-label">Производител</label>
                <select name="manufacturer_id" id="manufacturer_id" class="form-select">
                    <option value="">Всички</option>
                    @foreach ($manufacturers as $manufacturer)
                        <option value="{{ $manufacturer->id }}" @selected(request('manufacturer_id') == $manufacturer->id)>
                            {{ $manufacturer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="car_model_id" class="form-label">Модел</label>
                <select name="car_model_id" id="car_model_id" class="form-select">
                    <option value="">Всички</option>
                    @foreach ($carModels as $carModel)
        <!-- @ selected(..) означава избраната опция ако условието е true -->
                        <option value="{{ $carModel->id }}" data-manufacturer="{{ $carModel->manufacturer_id }}" @selected(request('car_model_id') == $carModel->id)>
                            {{ $carModel->manufacturer->name }} {{ $carModel->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="year" class="form-label">Година</label>
    <!-- name="year" чете $request->input('year') от контролера -->
    <!-- request('year') връща внесената стойност за да не се изтрие полето от търсенето -->
                <input type="number" name="year" id="year" class="form-control" value="{{ request('year') }}">
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100">Търси</button>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary">Изчисти</a>
            </div>
        </div>
    </form>

    @if ($cars->isEmpty())
        <p class="text-muted">Няма намерени автомобили.</p>
    @else
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Производител</th>
                    <th>Модел</th>
                    <th>Година</th>
                    <th>Километри</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cars as $car)
                    <tr>
                        <td>{{ $car->carModel->manufacturer->name }}</td>
                        <td>{{ $car->carModel->name }}</td>
                        <td>{{ $car->year }}</td>
                        <td>{{ number_format($car->mileage, 0, ',', ' ') }} км</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

<!--$cars->links() чертае бутоните за страниците -->
        {{ $cars->links() }}
    @endif

    <script>
        const manufacturerSelect = document.getElementById('manufacturer_id');
        const modelSelect = document.getElementById('car_model_id');

        function filterModels() {
            const manufacturerId = manufacturerSelect.value;

            for (const option of modelSelect.options) {
                // "Всички" винаги остава видима
                if (option.value === '') {
                    continue;
                }

                const matches = manufacturerId === '' || option.dataset.manufacturer === manufacturerId;

                option.hidden = !matches;
                option.disabled = !matches;

                // ако избраният модел е на друг производител, го изчистваме
                if (!matches && option.selected) {
                    modelSelect.value = '';
                }
            }
        }

        manufacturerSelect.addEventListener('change', filterModels);
        window.addEventListener('pageshow', filterModels);
    </script>
</x-layout>