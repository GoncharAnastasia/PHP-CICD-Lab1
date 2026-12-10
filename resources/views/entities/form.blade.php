@csrf

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Перевірте введені дані:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($entity === 'users')
    <x-form.input
        name="name"
        label="Ім’я користувача"
        :value="$item->name"
    />

    <x-form.input
        name="email"
        label="Електронна пошта"
        type="email"
        :value="$item->email"
    />

    <div class="mb-3">
        <label class="form-label">Пароль</label>
        <input type="password"
               name="password"
               class="form-control"
               minlength="8"
               autocomplete="new-password"
               @required(!$item->exists)>

        @if($item->exists)
            <div class="form-text">
                Залиште порожнім, якщо не потрібно змінювати пароль.
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">Роль користувача</label>
        <select name="role" class="form-select" required>
            <option value="customer"
                @selected(old('role', $item->role) === 'customer')>
                Покупець
            </option>
            <option value="admin"
                @selected(old('role', $item->role) === 'admin')>
                Адміністратор
            </option>
        </select>
    </div>
@endif

@if($entity === 'carts')
    <div class="mb-4">
        <label class="form-label">Власник кошика</label>
        <select name="user_id" class="form-select" required>
            <option value="">Оберіть користувача</option>

            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    @selected(old('user_id', $item->user_id) == $user->id)>
                    {{ $user->name }} — {{ $user->email }}
                </option>
            @endforeach
        </select>
    </div>

    @php
        $existingProducts = $item->exists
            ? $item->products
            : collect();

        $selected = session()->hasOldInput()
            ? old('selected_products', [])
            : $existingProducts->pluck('id')->toArray();
    @endphp

    <h4 class="mb-3">Товари кошика</h4>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Вибір</th>
                    <th>Товар</th>
                    <th>Категорія</th>
                    <th>Ціна</th>
                    <th>Кількість</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)
                    @php
                        $existing = $existingProducts->firstWhere('id', $product->id);
                    @endphp

                    <tr>
                        <td>
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="selected_products[]"
                                   value="{{ $product->id }}"
                                   @checked(in_array($product->id, (array) $selected))
                                   @disabled($product->stock < 1)>
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>{{ $product->category?->name ?? '—' }}</td>

                        <td>
                            {{ number_format($product->price, 2, '.', ' ') }} грн
                        </td>

                        <td>
                            <input type="number"
                                   name="quantities[{{ $product->id }}]"
                                   class="form-control"
                                   min="1"
                                   max="{{ $product->stock }}"
                                   value="{{ old('quantities.' . $product->id, $existing?->pivot->quantity ?? 1) }}"
                                   style="width:90px"
                                   @disabled($product->stock < 1)>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="alert alert-info">
        Загальна сума кошика розраховується автоматично.
    </div>
@endif

@if(in_array($entity, ['payments', 'deliveries']))
    <div class="mb-3">
        <label class="form-label">Замовлення</label>
        <select name="order_id" class="form-select" required>
            <option value="">Оберіть замовлення</option>

            @foreach($orders as $order)
                <option value="{{ $order->id }}"
                    @selected(old('order_id', $item->order_id) == $order->id)>
                    Замовлення #{{ $order->id }} —
                    {{ number_format($order->total_amount, 2, '.', ' ') }} грн
                </option>
            @endforeach
        </select>
    </div>
@endif

@if($entity === 'payments')
    <div class="mb-3">
        <label class="form-label">Спосіб оплати</label>
        <select name="method" class="form-select" required>
            @foreach([
                'card' => 'Банківська картка',
                'cash' => 'Готівка',
                'bank_transfer' => 'Банківський переказ'
            ] as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('method', $item->method) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Статус оплати</label>
        <select name="status" class="form-select" required>
            @foreach([
                'pending' => 'Очікується',
                'paid' => 'Оплачено',
                'failed' => 'Помилка оплати'
            ] as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('status', $item->status) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    <x-form.input
        name="reference"
        label="Номер транзакції"
        :value="$item->reference"
    />

    <div class="alert alert-info">
        Сума оплати визначається автоматично на основі замовлення.
    </div>
@endif

@if($entity === 'deliveries')
    <div class="mb-3">
        <label class="form-label">Спосіб доставки</label>
        <select name="method" class="form-select" required>
            @foreach([
                'courier' => 'Кур’єр',
                'nova_poshta' => 'Нова пошта',
                'pickup' => 'Самовивіз'
            ] as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('method', $item->method) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Адреса доставки</label>
        <textarea name="address"
                  class="form-control"
                  rows="3"
                  required>{{ old('address', $item->address) }}</textarea>
    </div>

    <x-form.input
        name="tracking_number"
        label="Номер відправлення"
        :value="$item->tracking_number"
    />

    <div class="mb-3">
        <label class="form-label">Статус доставки</label>
        <select name="status" class="form-select" required>
            @foreach([
                'pending' => 'Очікується',
                'shipped' => 'Відправлено',
                'delivered' => 'Доставлено'
            ] as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('status', $item->status) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>
@endif

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        Зберегти
    </button>

    <a href="{{ route('entities.index', $entity) }}"
       class="btn btn-outline-secondary">
        Скасувати
    </a>
</div>