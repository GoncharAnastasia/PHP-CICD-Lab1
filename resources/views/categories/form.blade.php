@csrf

<x-form.input
    name="name"
    label="Назва категорії"
    :value="$category->name ?? ''"
/>

<x-form.input
    name="slug"
    label="Ідентифікатор категорії (Slug)"
    :value="$category->slug ?? ''"
/>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">
        Опис категорії
    </label>

    <textarea name="description"
        id="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<input type="hidden" name="is_active" value="0">

<div class="form-check form-switch mb-4">
    <input type="checkbox"
        name="is_active"
        id="is_active"
        value="1"
        class="form-check-input"
        @checked(old('is_active', $category->is_active ?? true))>

    <label for="is_active" class="form-check-label">
        Активна категорія
    </label>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4">
        Зберегти категорію
    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-outline-secondary">
        Скасувати
    </a>
</div>