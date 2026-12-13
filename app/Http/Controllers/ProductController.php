<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Product::class);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => Product::with('category')->get(),
            ]);
        }

        $items = Product::with(['category', 'user'])
            ->latest('id')
            ->paginate(10);

        return view('products.index', compact('items'));
    }

    public function show(Request $request, string $id)
    {
        $product = Product::with(['category', 'user'])->find($id);

        if (! $product) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Товар не знайдено',
                ], 404);
            }

            abort(404);
        }

        $this->authorize('view', $product);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $product->makeHidden('user'),
            ]);
        }

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $this->authorize('create', Product::class);

        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $validator = Validator::make(
            $request->all(),
            $this->rules(),
            $this->messages()
        );

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->route('products.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['user_id'] = $request->user()->id;

        $product = Product::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'created',
                'data' => $product->load('category'),
            ], 201);
        }

        return redirect()->route('products.index')
            ->with('success', 'Товар успішно створено!');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        $this->authorize('update', $product);

        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $this->authorize('update', $product);

        $validator = Validator::make(
            $request->all(),
            $this->rules($product),
            $this->messages()
        );

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->route('products.edit', $product->id)
                ->withErrors($validator)
                ->withInput();
        }

        $product->update($validator->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $product->load('category'),
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Товар успішно оновлено!');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $this->authorize('delete', $product);

        if ($product->orders()->exists() || $product->carts()->exists()) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Неможливо видалити товар, який використовується у замовленнях або кошиках.',
                ], 409);
            }

            return redirect()->route('products.index')
                ->with('error', 'Неможливо видалити товар, який використовується у замовленнях або кошиках.');
        }

        $product->delete();

        if (request()->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('products.index')
            ->with('success', 'Товар успішно видалено!');
    }

    private function rules(?Product $product = null): array
    {
        $skuRule = Rule::unique('products', 'sku');

        if ($product) {
            $skuRule->ignore($product->id);
        }

        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:255', $skuRule],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Введіть назву товару.',
            'name.string' => 'Назва повинна бути текстом.',
            'name.min' => 'Назва повинна містити щонайменше 2 символи.',
            'name.max' => 'Назва не повинна перевищувати 255 символів.',
            'category_id.required' => 'Оберіть категорію товару.',
            'category_id.exists' => 'Обрана категорія не існує.',
            'sku.required' => 'Введіть артикул товару.',
            'sku.string' => 'Артикул повинен бути текстом.',
            'sku.max' => 'Артикул не повинен перевищувати 255 символів.',
            'sku.unique' => 'Товар із таким артикулом уже існує.',
            'description.string' => 'Опис повинен бути текстом.',
            'price.required' => 'Введіть ціну товару.',
            'price.numeric' => 'Ціна повинна бути числом.',
            'price.min' => 'Ціна не може бути від’ємною.',
            'price.max' => 'Перевищено максимально допустиму ціну.',
            'stock.required' => 'Введіть кількість товару на складі.',
            'stock.integer' => 'Кількість повинна бути цілим числом.',
            'stock.min' => 'Кількість не може бути від’ємною.',
            'is_active.boolean' => 'Некоректний статус товару.',
        ];
    }
}
