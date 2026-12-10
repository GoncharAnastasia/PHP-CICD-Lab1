@csrf

<x-form.input
    name="name"
    label="Назва товару"
    :value="$product->name ?? ''"
/>

<div class="mb-3">
    <label for="category_id" class="form-label fw-semibold">
        Категорія
    </label>

    <select name="category_id" id="category_id"
        class="form-select @error('category_id') is-invalid @enderror">

        <option value="">Оберіть категорію</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<x-form.input
    name="sku"
    label="Артикул (SKU)"
    :value="$product->sku ?? ''"
/>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">
        Опис товару
    </label>

    <textarea name="description" id="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <x-form.input
            name="price"
            label="Ціна (грн)"
            type="number"
            step="0.01"
            min="0"
            :value="$product->price ?? ''"
        />
    </div>

    <div class="col-md-6">
        <x-form.input
            name="stock"
            label="Кількість на складі"
            type="number"
            min="0"
            :value="$product->stock ?? ''"
        />
    </div>
</div>

<input type="hidden" name="is_active" value="0">

<div class="form-check form-switch mb-4">
    <input type="checkbox"
        name="is_active"
        id="is_active"
        value="1"
        class="form-check-input"
        @checked(old('is_active', $product->is_active ?? true))>

    <label for="is_active" class="form-check-label">
        Активний товар
    </label>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4">
        Зберегти товар
    </button>

    <a href="{{ route('products.index') }}"
       class="btn btn-outline-secondary">
        Скасувати
    </a>
</div>