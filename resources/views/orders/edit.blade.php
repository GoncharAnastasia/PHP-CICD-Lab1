@extends('layouts.app')

@section('title', 'Редагування замовлення')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Редагування замовлення №{{ $order->id }}</h1>
    <p class="text-muted">
        Покупець: {{ $order->user?->name }}
    </p>
</div>

@php
    $selected = old(
        'selected_products',
        $order->products->pluck('id')->toArray()
    );
@endphp

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h4 class="fw-bold mb-2">Вибір товарів</h4>

        <p class="text-muted">
            Позначте потрібні товари та вкажіть їх кількість.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('orders.products.sync', $order->id) }}">

            @csrf
            @method('PUT')

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Вибір</th>
                            <th>Назва товару</th>
                            <th>Категорія</th>
                            <th>Ціна</th>
                            <th>Кількість</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($products as $product)
                            @php
                                $existing = $order->products->firstWhere('id', $product->id);
                            @endphp

                            <tr>
                                <td>
                                    <input type="checkbox"
                                        class="form-check-input"
                                        name="selected_products[]"
                                        value="{{ $product->id }}"
                                        aria-label="Обрати {{ $product->name }}"
                                        @checked(in_array($product->id, (array) $selected))>
                                </td>

                                <td class="fw-semibold">
                                    {{ $product->name }}
                                </td>

                                <td>
                                    {{ $product->category?->name ?? '—' }}
                                </td>

                                <td>
                                    {{ number_format($product->price, 2, '.', ' ') }} грн
                                </td>

                                <td>
                                    <input type="number"
                                        class="form-control"
                                        style="width: 100px"
                                        name="quantities[{{ $product->id }}]"
                                        min="1"
                                        aria-label="Кількість {{ $product->name }}"
                                        value="{{ old('quantities.' . $product->id, $existing?->pivot->quantity ?? 1) }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mt-3">
                Загальна вартість замовлення буде автоматично
                перерахована після збереження.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    Зберегти замовлення
                </button>

                <a href="{{ route('orders.show', $order->id) }}"
                   class="btn btn-outline-secondary">
                    Скасувати
                </a>
            </div>
        </form>
    </div>
</div>
@endsection