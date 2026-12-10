@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">{{ $product->name }}</h1>
        <p class="text-muted">Детальна інформація про товар</p>
    </div>

    <a href="{{ route('products.edit', $product->id) }}"
       class="btn btn-primary">
        Редагувати товар
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4">Характеристики товару</h4>

        <table class="table">
            <tr>
                <th>ID</th>
                <td>{{ $product->id }}</td>
            </tr>
            <tr>
                <th>Артикул</th>
                <td>{{ $product->sku }}</td>
            </tr>
            <tr>
                <th>Категорія</th>
                <td>{{ $product->category?->name ?? '—' }}</td>
            </tr>
            <tr>
                <th>Ціна</th>
                <td>{{ number_format($product->price, 2, '.', ' ') }} грн</td>
            </tr>
            <tr>
                <th>Кількість на складі</th>
                <td>{{ $product->stock }}</td>
            </tr>
            <tr>
                <th>Статус</th>
                <td>{{ $product->is_active ? 'Активний' : 'Неактивний' }}</td>
            </tr>
            <tr>
                <th>Опис</th>
                <td>{{ $product->description ?: 'Опис відсутній' }}</td>
            </tr>
        </table>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Пов'язані замовлення</h5>

                @forelse($product->orders as $order)
                    <div class="border-bottom py-2">
                        Замовлення №{{ $order->id }}
                        — кількість: {{ $order->pivot->quantity }}
                    </div>
                @empty
                    <p class="text-muted">Замовлення відсутні</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Пов'язані кошики</h5>

                @forelse($product->carts as $cart)
                    <div class="border-bottom py-2">
                        Кошик №{{ $cart->id }}
                        — кількість: {{ $cart->pivot->quantity }}
                    </div>
                @empty
                    <p class="text-muted">Кошики відсутні</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<a href="{{ route('products.index') }}"
   class="btn btn-outline-secondary">
    Повернутися до каталогу
</a>
@endsection