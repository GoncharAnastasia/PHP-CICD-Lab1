@extends('layouts.app')

@section('title', 'Каталог товарів')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">Каталог товарів</h1>
        <p class="text-muted mb-0">
            Управління асортиментом NovaShop
        </p>
    </div>

    @can('create', \App\Models\Product::class)
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Додати товар
        </a>
    @endcan
</div>

@guest
    <div class="alert alert-info">
        Для створення власних товарів
        <a href="{{ route('login') }}">увійдіть до системи</a>
        або
        <a href="{{ route('register') }}">зареєструйтеся</a>.
    </div>
@endguest

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Назва товару</th>
                        <th>Артикул</th>
                        <th>Категорія</th>
                        <th>Ціна</th>
                        <th>Залишок</th>
                        <th>Власник</th>
                        <th>Статус</th>
                        <th>Дії</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $product)
                        <tr>
                            <td>{{ $product->id }}</td>

                            <td class="fw-semibold">
                                {{ $product->name }}
                            </td>

                            <td>{{ $product->sku }}</td>

                            <td>{{ $product->category?->name ?? '—' }}</td>

                            <td>
                                {{ number_format($product->price, 2, '.', ' ') }} грн
                            </td>

                            <td>{{ $product->stock }}</td>

                            <td>
                                {{ $product->user?->name ?? 'Не призначено' }}

                                @if(auth()->check() && auth()->id() === $product->user_id)
                                    <span class="badge bg-primary">Мій товар</span>
                                @endif
                            </td>

                            <td>
                                @if($product->is_active)
                                    <span class="badge bg-success">
                                        Активний
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Неактивний
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Перегляд
                                    </a>

                                    @can('update', $product)
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Редагувати
                                        </a>
                                    @endcan

                                    @can('delete', $product)
                                        <form method="POST"
                                              action="{{ route('products.destroy', $product->id) }}"
                                              onsubmit="return confirm('Видалити цей товар?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger">
                                                Видалити
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Товари відсутні
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection