<div class="mb-3">
    <label for="name" class="form-label">Име</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $manufacturer->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="founded_year" class="form-label">Година на основаване</label>
    <input type="number" name="founded_year" id="founded_year"
           class="form-control @error('founded_year') is-invalid @enderror"
           value="{{ old('founded_year', $manufacturer->founded_year ?? '') }}" required>
    @error('founded_year')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>