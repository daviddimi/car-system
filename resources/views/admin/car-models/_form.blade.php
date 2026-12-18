<div class="mb-3">
    <label for="manufacturer_id" class="form-label">Производител</label>
    <select name="manufacturer_id" id="manufacturer_id"
            class="form-select @error('manufacturer_id') is-invalid @enderror" required>
        <option value="">-- Изберете производител --</option>
        @foreach ($manufacturers as $manufacturer)
            <option value="{{ $manufacturer->id }}"
                @selected(old('manufacturer_id', $carModel->manufacturer_id ?? '') == $manufacturer->id)>
                {{ $manufacturer->name }}
            </option>
        @endforeach
    </select>
    @error('manufacturer_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Име на модела</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $carModel->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>