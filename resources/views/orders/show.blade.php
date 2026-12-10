@extends('layouts.app')

@section('title', 'Замовлення №' . $order->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">Замовлення №{{ $order->id }}</h1>
        <p class="text-muted">Детальна інформація про замовлення</p>
    </div>

    @if($order->status === 'pending' && $order->payment?->status !== 'paid')
        <a href="{{ route('orders.edit', $order->id) }}"
           class="btn btn-primary">
            Редагувати замовлення
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-3">Основна інформація</h4>

        <table class="table">
            <tr>
                <th>Номер замовлення</th>
                <td>#{{ $order->id }}</td>
            </tr>
            <tr>
                <th>Покупець</th>
                <td>{{ $order->user?->name ?? '—' }}</td>
            </tr>
            <tr>
                <th>Контактний телефон</th>
                <td>{{ $order->contact_phone ?? '—' }}</td>
            </tr>
            <tr>
                <th>Статус</th>
                <td>{{ match($order->status) {
                    'pending' => 'Очікує обробки',
                    'processing' => 'В обробці',
                    'completed' => 'Завершено',
                    'cancelled' => 'Скасовано',
                    default => $order->status
                } }}</td>
            </tr>
            <tr>
                <th>Загальна сума</th>
                <td class="fw-bold text-primary">
                    {{ number_format($order->total_amount, 2, '.', ' ') }} грн
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-3">Товари замовлення</h4>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Товар</th>
                        <th>Категорія</th>
                        <th>Кількість</th>
                        <th>Ціна за одиницю</th>
                        <th>Сума</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->products as $product)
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
                                Товари відсутні
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Оплата</h5>

                @if($order->payment)
                    <p>Спосіб: {{ $order->payment->method }}</p>
                    <p>Статус: {{ $order->payment->status === 'paid' ? 'Оплачено' : $order->payment->status }}</p>
                    <p class="mb-0">
                        Сума: {{ number_format($order->payment->amount, 2, '.', ' ') }} грн
                    </p>
                @else
                    <p class="text-muted">Інформація про оплату відсутня</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Доставка</h5>

                @if($order->delivery)
                    <p>Спосіб: {{ $order->delivery->method }}</p>
                    <p>Адреса: {{ $order->delivery->address }}</p>
                    <p class="mb-0">Статус: {{ $order->delivery->status }}</p>
                @else
                    <p class="text-muted">Інформація про доставку відсутня</p>
                @endif
            </div>
        </div>
    </div>
</div>

<a href="{{ route('orders.index') }}"
   class="btn btn-outline-secondary">
    Повернутися до замовлень
</a>
@endsection