<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function __construct(private CategoryService $service) {}

    public function categories(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $this->service->all(),
            ]);
        }

        $items = $this->service->paginate();

        return view('categories.index', compact('items'));
    }

    public function show(Category $category)
    {
        $category->load('products');

        return view('categories.show', compact('category'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно створено!');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->service->update($category, $request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно оновлено!');
    }

    public function destroy(Category $category)
    {

        if (! $this->service->delete($category)) {
            return redirect()->route('categories.index')
                ->with('error', 'Неможливо видалити категорію, яка містить товари.');
        }

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно видалено!');
    }
}
