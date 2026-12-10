<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CatalogController extends Controller
{
    public function categories(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => Category::withCount('products')
                    ->with('products')->get(),
            ]);
        }

        $items = Category::withCount('products')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('items'));
    }

    public function show(string $id)
    {
        $category = Category::with('products')->findOrFail($id);

        return view('categories.show', compact('category'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            $this->rules(),
            $this->messages()
        );

        if ($validator->fails()) {
            return redirect()->route('categories.create')
                ->withErrors($validator)
                ->withInput();
        }

        Category::create($validator->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно створено!');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validator = Validator::make(
            $request->all(),
            $this->rules($category),
            $this->messages()
        );

        if ($validator->fails()) {
            return redirect()->route('categories.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        $category->update($validator->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно оновлено!');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Неможливо видалити категорію, яка містить товари.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно видалено!');
    }

    private function rules(?Category $category = null): array
    {
        $slugRule = Rule::unique('categories', 'slug');

        if ($category) {
            $slugRule->ignore($category->id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', $slugRule],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Введіть назву категорії.',
            'name.max' => 'Назва занадто довга.',
            'slug.required' => 'Введіть ідентифікатор категорії.',
            'slug.unique' => 'Такий ідентифікатор уже існує.',
            'slug.alpha_dash' => 'Використовуйте літери, цифри та дефіси.',
            'is_active.required' => 'Оберіть статус категорії.',
        ];
    }
}
