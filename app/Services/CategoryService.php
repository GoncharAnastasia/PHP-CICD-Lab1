<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    public function all()
    {
        return Category::withCount('products')
            ->with('products')->get();
    }

    public function paginate()
    {
        return Category::withCount('products')
            ->orderBy('name')->paginate(10);
    }

    public function create(array $data): Category
    {
        return DB::transaction(fn () => Category::create($data));
    }

    public function update(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data) {
            $category->update($data);

            return $category;
        });
    }

    public function delete(Category $category): bool
    {
        return DB::transaction(function () use ($category) {
            if ($category->products()->exists()) {
                return false;
            }

            return (bool) $category->delete();
        });
    }
}
