@extends('layouts.app')

@section('title', 'Замовлення')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="fw-bold">Замовлення</h1>
        <p class="text-muted mb-0">Управління замовленнями NovaShop</p>
    </div>

    @if(auth()->user()?->role === 'admin')
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            + Створити замовлення
        </a>
    @endif
</div>

@php
    $statuses = [
        'pending' => 'Очікує обробки',
        'processing' => 'В обробці',
        'confirmed' => 'Підтверджено',
        'shipped' => 'Відправлено',
        'delivered' => 'Доставлено',
        'completed' => 'Завершено',
        'cancelled' => 'Скасовано',
    ];
@endphp

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>№</th>
                        <th>Покупець</th>
                        <th>Товари</th>
                        <th>Загальна сума</th>
                        <th>Статус</th>
                        <th>Дії</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $order)
                        <tr>
                            <td class="fw-bold">#{{ $order->id }}</td>

                            <td>{{ $order->user?->name ?? '—' }}</td>

                            <td>{{ $order->products->count() }}</td>

                            <td>
                                {{ number_format($order->total_amount, 2, '.', ' ') }} грн
                            </td>

                            <td>
                                <span class="badge {{ match($order->status) {
                                    'pending' => 'bg-warning text-dark',
                                    'completed', 'delivered' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-primary'
                                } }}">
                                    {{ $statuses[$order->status] ?? $order->status }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Перегляд
                                    </a>

                                    @if($order->status === 'pending' && $order->payment?->status !== 'paid')
                                        <a href="{{ route('orders.edit', $order->id) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Редагувати
                                        </a>
                                    @endif

                                    @if(auth()->user()?->role === 'admin' &&
                                        $order->status === 'pending' &&
                                        (!$order->payment || $order->payment->status === 'pending'))

                                        <form method="POST"
                                              action="{{ route('orders.destroy', $order->id) }}"
                                              onsubmit="return confirm('Ви впевнені, що хочете видалити це замовлення?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Видалити
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Замовлення відсутні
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