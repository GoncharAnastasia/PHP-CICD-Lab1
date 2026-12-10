<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EntityManagementController extends Controller
{
    private function config(string $entity): array
    {
        return match ($entity) {
            'users' => [
                'model' => User::class,
                'title' => 'Користувачі',
                'fields' => [
                    'name' => 'Ім’я',
                    'email' => 'Електронна пошта',
                    'role' => 'Роль',
                ],
            ],
            'carts' => [
                'model' => Cart::class,
                'title' => 'Кошики',
                'fields' => [
                    'user_id' => 'Користувач',
                    'total_amount' => 'Загальна сума',
                ],
            ],
            'payments' => [
                'model' => Payment::class,
                'title' => 'Оплати',
                'fields' => [
                    'order_id' => 'Замовлення',
                    'method' => 'Спосіб оплати',
                    'amount' => 'Сума',
                    'status' => 'Статус',
                    'reference' => 'Номер транзакції',
                ],
            ],
            'deliveries' => [
                'model' => Delivery::class,
                'title' => 'Доставка',
                'fields' => [
                    'order_id' => 'Замовлення',
                    'method' => 'Спосіб доставки',
                    'address' => 'Адреса',
                    'tracking_number' => 'Номер відправлення',
                    'status' => 'Статус',
                ],
            ],
            default => abort(404),
        };
    }

    public function index(string $entity)
    {
        $config = $this->config($entity);

        $items = $config['model']::latest('id')->paginate(10);

        return view('entities.index', compact(
            'entity', 'config', 'items'
        ));
    }

    public function show(string $entity, string $id)
    {
        $config = $this->config($entity);
        $item = $config['model']::findOrFail($id);

        if ($entity === 'carts') {
            $item->load('products.category', 'user');
        }

        return view('entities.show', compact(
            'entity', 'config', 'item'
        ));
    }

    public function create(string $entity)
    {
        $config = $this->config($entity);
        $item = new $config['model'];

        return $this->formView(
            'entities.create', $entity, $config, $item
        );
    }

    public function edit(string $entity, string $id)
    {
        $config = $this->config($entity);
        $item = $config['model']::findOrFail($id);

        return $this->formView(
            'entities.edit', $entity, $config, $item
        );
    }

    private function formView($view, $entity, $config, $item)
    {
        $users = User::orderBy('name')->get();
        $orders = Order::latest('id')->get();
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view($view, compact(
            'entity', 'config', 'item',
            'users', 'orders', 'products'
        ));
    }

    public function store(Request $request, string $entity)
    {
        $config = $this->config($entity);
        $item = new $config['model'];

        $this->saveEntity($request, $entity, $item);

        return redirect()->route('entities.index', $entity)
            ->with('success', 'Запис успішно створено!');
    }

    public function update(
        Request $request,
        string $entity,
        string $id
    ) {
        $config = $this->config($entity);
        $item = $config['model']::findOrFail($id);

        $this->saveEntity($request, $entity, $item);

        return redirect()->route('entities.index', $entity)
            ->with('success', 'Запис успішно оновлено!');
    }

    private function saveEntity(Request $request, string $entity, $item): void
    {
        $id = $item->id;

        $rules = match ($entity) {
            'users' => [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required', 'email', 'max:255',
                    Rule::unique('users')->ignore($id),
                ],
                'password' => [
                    $id ? 'nullable' : 'required',
                    'string', 'min:8', 'max:72',
                ],
                'role' => ['required', 'in:admin,customer'],
            ],
            'carts' => [
                'user_id' => [
                    'required', 'exists:users,id',
                    Rule::unique('carts')->ignore($id),
                ],
                'selected_products' => ['nullable', 'array'],
                'selected_products.*' => [
                    'integer', 'distinct', 'exists:products,id',
                ],
                'quantities' => ['nullable', 'array'],
                'quantities.*' => ['integer', 'min:1', 'max:10000'],
            ],
            'payments' => [
                'order_id' => [
                    'required', 'exists:orders,id',
                    Rule::unique('payments')->ignore($id),
                ],
                'method' => ['required', 'in:card,cash,bank_transfer'],
                'status' => ['required', 'in:pending,paid,failed'],
                'reference' => [
                    'nullable', 'string', 'max:255',
                    Rule::unique('payments')->ignore($id),
                ],
            ],
            'deliveries' => [
                'order_id' => [
                    'required', 'exists:orders,id',
                    Rule::unique('deliveries')->ignore($id),
                ],
                'method' => ['required', 'in:courier,nova_poshta,pickup'],
                'address' => ['required', 'string', 'max:1000'],
                'status' => ['required', 'in:pending,shipped,delivered'],
                'tracking_number' => [
                    'nullable', 'string', 'max:255',
                    Rule::unique('deliveries')->ignore($id),
                ],
            ],
        };

        $data = $request->validate($rules);

        DB::transaction(function () use ($entity, $item, $data) {
            if ($entity === 'users') {
                if (empty($data['password'])) {
                    unset($data['password']);
                } else {
                    $data['password'] = bcrypt($data['password']);
                }

                if ($item->id === auth()->id()) {
                    $data['role'] = 'admin';
                }
            }

            if ($entity === 'payments') {
                if ($item->exists && $item->status === 'paid') {
                    abort(403, 'Оплачену транзакцію не можна змінювати.');
                }

                $data['amount'] = Order::findOrFail(
                    $data['order_id']
                )->total_amount;
            }

            if ($entity === 'carts') {
                $products = $data['selected_products'] ?? [];
                $quantities = $data['quantities'] ?? [];

                unset($data['selected_products'], $data['quantities']);

                $total = 0;
                $pivot = [];

                foreach ($products as $productId) {
                    $product = Product::findOrFail($productId);
                    $quantity = (int) ($quantities[$productId] ?? 1);

                    if (! $product->is_active || $quantity > $product->stock) {
                        throw ValidationException::withMessages([
                            'selected_products' => 'Товар недоступний або недостатньо залишків: '.$product->name,
                        ]);
                    }

                    $pivot[$productId] = [
                        'quantity' => $quantity,
                        'unit_price' => $product->price,
                    ];

                    $total += $quantity * $product->price;
                }

                if ($total > 9999999999.99) {
                    throw ValidationException::withMessages([
                        'selected_products' => 'Перевищено допустиму суму кошика.',
                    ]);
                }

                $data['total_amount'] = $total;

                $item->fill($data)->save();
                $item->products()->sync($pivot);

                return;
            }

            $item->fill($data)->save();
        });
    }

    public function destroy(string $entity, string $id)
    {
        $config = $this->config($entity);
        $item = $config['model']::findOrFail($id);

        if ($entity === 'users' &&
            ($item->id === auth()->id() ||
            $item->orders()->exists())) {
            return back()->with(
                'error',
                'Цього користувача не можна видалити.'
            );
        }

        if ($entity === 'payments' && $item->status === 'paid') {
            return back()->with(
                'error',
                'Оплачену транзакцію не можна видалити.'
            );
        }

        if ($entity === 'deliveries' && $item->status === 'delivered') {
            return back()->with(
                'error',
                'Завершену доставку не можна видалити.'
            );
        }

        $item->delete();

        return redirect()->route('entities.index', $entity)
            ->with('success', 'Запис успішно видалено!');
    }
}
