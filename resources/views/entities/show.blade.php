@extends('layouts.app')

@section('title', 'Детальний перегляд')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="fw-bold">{{ $config['title'] }} · #{{ $item->id }}</h1>
        <p class="text-muted mb-0">Детальна інформація про запис</p>
    </div>

    <a href="{{ route('entities.index', $entity) }}"
       class="btn btn-outline-secondary">
        Назад до списку
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="mb-4">Основна інформація</h4>

        <table class="table">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td>#{{ $item->id }}</td>
                </tr>

                @foreach($config['fields'] as $field => $label)
                    <tr>
                        <th style="width:35%">{{ $label }}</th>
                        <td>
                            @if(in_array($field, ['amount', 'total_amount']))
                                {{ number_format($item->$field, 2, '.', ' ') }} грн
                            @elseif($field === 'role')
                                {{ $item->$field === 'admin' ? 'Адміністратор' : 'Покупець' }}
                            @else
                                {{ $item->$field ?? '—' }}
                            @endif
                        </td>
                    </tr>
                @endforeach

                <tr>
                    <th>Дата створення</th>
                    <td>{{ $item->created_at?->format('d.m.Y H:i') }}</td>
                </tr>

                <tr>
                    <th>Останнє оновлення</th>
                    <td>{{ $item->updated_at?->format('d.m.Y H:i') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@if($entity === 'carts')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="mb-3">Вміст кошика</h4>

            <p>
                <strong>Власник:</strong>
                {{ $item->user?->name ?? '—' }}
            </p>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Товар</th>
                            <th>Категорія</th>
                            <th>Кількість</th>
                            <th>Ціна</th>
                            <th>Сума</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($item->products as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category?->name ?? '—' }}</td>
                                <td>{{ $product->pivot->quantity }}</td>
                                <td>
                                    {{ number_format($product->pivot->unit_price, 2, '.', ' ') }} грн
                                </td>
                                <td>
                                    {{ number_format($product->pivot->quantity * $product->pivot->unit_price, 2, '.', ' ') }} грн
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Кошик порожній
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-end fs-5 fw-bold">
                Загальна сума:
                {{ number_format($item->total_amount, 2, '.', ' ') }} грн
            </div>
        </div>
    </div>
@endif

@if(in_array($entity, ['payments', 'deliveries']))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4>Пов’язане замовлення</h4>

            <a href="{{ route('orders.show', $item->order_id) }}"
               class="btn btn-outline-primary mt-2">
                Переглянути замовлення #{{ $item->order_id }}
            </a>
        </div>
    </div>
@endif

@unless($entity === 'payments' && $item->status === 'paid')
    <a href="{{ route('entities.edit', [$entity, $item->id]) }}"
       class="btn btn-primary">
        Редагувати запис
    </a>
@endunless
@endsection