@extends('layouts.app')

@section('title', 'Створення замовлення')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Створення замовлення</h1>
    <p class="text-muted">
        Оберіть покупця та товари для нового замовлення.
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Перевірте введені дані:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('orders.store') }}">
    @csrf

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="mb-3">Інформація про покупця</h4>

            <div class="mb-3">
                <label class="form-label">Покупець</label>
                <select name="user_id" class="form-select" required>
                    <option value="">Оберіть покупця</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}"
                            @selected(old('user_id') == $user->id)>
                            {{ $user->name }} — {{ $user->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <x-form.input
                name="contact_phone"
                label="Контактний телефон"
                type="tel"
                placeholder="+380XXXXXXXXX"
            />
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="mb-3">Товари замовлення</h4>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Вибір</th>
                            <th>Назва товару</th>
                            <th>Категорія</th>
                            <th>Ціна</th>
                            <th>На складі</th>
                            <th>Кількість</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        name="selected_products[]"
                                        value="{{ $product->id }}"
                                        @checked(in_array($product->id, (array) old('selected_products', [])))
                                        @disabled($product->stock < 1)
                                    >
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
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <input
                                        type="number"
                                        class="form-control"
                                        name="quantities[{{ $product->id }}]"
                                        value="{{ old('quantities.' . $product->id, 1) }}"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        style="width: 90px"
                                        @disabled($product->stock < 1)
                                    >
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="alert alert-info">
        Загальна вартість замовлення буде розрахована автоматично.
        Початковий статус замовлення — очікує обробки.
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            Створити замовлення
        </button>

        <a href="{{ route('orders.index') }}"
           class="btn btn-outline-secondary">
            Скасувати
        </a>
    </div>
</form>
@endsection