@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">{{ $category->name }}</h1>
        <p class="text-muted">Детальна інформація про категорію</p>
    </div>

    @if(auth()->user()?->role === 'admin')
        <a href="{{ route('categories.edit', $category->id) }}"
           class="btn btn-primary">
            Редагувати категорію
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-3">Інформація про категорію</h4>

        <table class="table">
            <tr>
                <th>ID</th>
                <td>{{ $category->id }}</td>
            </tr>
            <tr>
                <th>Назва</th>
                <td>{{ $category->name }}</td>
            </tr>
            <tr>
                <th>Ідентифікатор</th>
                <td>{{ $category->slug }}</td>
            </tr>
            <tr>
                <th>Опис</th>
                <td>{{ $category->description ?: 'Опис відсутній' }}</td>
            </tr>
            <tr>
                <th>Статус</th>
                <td>{{ $category->is_active ? 'Активна' : 'Неактивна' }}</td>
            </tr>
            <tr>
                <th>Кількість товарів</th>
                <td>{{ $category->products->count() }}</td>
            </tr>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-3">Товари цієї категорії</h4>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Назва товару</th>
                        <th>Артикул</th>
                        <th>Ціна</th>
                        <th>Залишок</th>
                        <th>Дії</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($category->products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ number_format($product->price, 2, '.', ' ') }} грн</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Перегляд
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Товари відсутні
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<a href="{{ route('categories.index') }}"
   class="btn btn-outline-secondary">
    Повернутися до категорій
</a>
@endsection