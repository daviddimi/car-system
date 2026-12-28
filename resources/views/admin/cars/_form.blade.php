<div class="mb-3">
    <label for="car_model_id" class="form-label">Модел</label>
    <select name="car_model_id" id="car_model_id"
            class="form-select @error('car_model_id') is-invalid @enderror" required>
        <option value="">-- Изберете модел --</option>
        @foreach ($carModels as $carModel)
            <option value="{{ $carModel->id }}"
                @selected(old('car_model_id', $car->car_model_id ?? '') == $carModel->id)>
                {{ $carModel->manufacturer->name }} {{ $carModel->name }}
            </option>
        @endforeach
    </select>
    @error('car_model_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="year" class="form-label">Година на производство</label>
        <input type="number" name="year" id="year"
               class="form-control @error('year') is-invalid @enderror"
               value="{{ old('year', $car->year ?? '') }}" required>
        @error('year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="mileage" class="form-label">Изминати километри</label>
        <input type="number" name="mileage" id="mileage"
               class="form-control @error('mileage') is-invalid @enderror"
               value="{{ old('mileage', $car->mileage ?? '') }}" required>
        @error('mileage')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="image" class="form-label">Снимка</label>

    @if (! empty($car?->image))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $car->image) }}" alt="Текуща снимка" class="img-thumbnail" style="max-height: 150px;">
            <div class="form-text">Качете нова снимка, за да замените текущата.</div>
            <div class="form-check mt-2">
            <input type="checkbox" name="remove_image" id="remove_image" value="1"
            class="form-check-input" @checked(old('remove_image'))>
            <label for="remove_image" class="form-check-label">Премахни снимката</label>
    </div>
        </div>
    @endif

    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
           class="form-control @error('image') is-invalid @enderror">
    <div class="form-text">JPG, PNG или WEBP, до 2 MB, минимум 300×200 px.</div>
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>