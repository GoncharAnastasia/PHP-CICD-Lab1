<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Management\ManagementRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ManagementService;

class EntityManagementController extends Controller
{
    public function __construct(private ManagementService $service) {}

    public function index(string $entity)
    {
        $config = $this->service->config($entity);

        $items = $config['model']::latest('id')->paginate(10);

        return view('entities.index', compact(
            'entity', 'config', 'items'
        ));
    }

    public function show(string $entity, string $id)
    {
        $config = $this->service->config($entity);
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
        $config = $this->service->config($entity);
        $item = new $config['model'];

        return $this->formView(
            'entities.create', $entity, $config, $item
        );
    }

    public function edit(string $entity, string $id)
    {
        $config = $this->service->config($entity);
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

    public function store(ManagementRequest $request, string $entity)
    {
        $config = $this->service->config($entity);
        $item = new $config['model'];

        $this->service->save($entity, $item, $request->validated());

        return redirect()->route('entities.index', $entity)
            ->with('success', 'Запис успішно створено!');
    }

    public function update(
        ManagementRequest $request,
        string $entity,
        string $id
    ) {
        $config = $this->service->config($entity);
        $item = $config['model']::findOrFail($id);

        $this->service->save($entity, $item, $request->validated());

        return redirect()->route('entities.index', $entity)
            ->with('success', 'Запис успішно оновлено!');
    }

    public function destroy(string $entity, string $id)
    {
        $config = $this->service->config($entity);
        $item = $config['model']::findOrFail($id);

        $error = $this->service->delete($entity, $item);

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return redirect()->route('entities.index', $entity)
            ->with('success', 'Запис успішно видалено!');
    }
}
