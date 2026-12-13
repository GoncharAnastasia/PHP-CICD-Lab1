<?php

namespace App\Http\Requests\Category;

use App\Models\Category;

class UpdateCategoryRequest extends StoreCategoryRequest
{
    public function rules(): array
    {
        $category = $this->route('category');

        return $this->categoryRules($category instanceof Category
            ? $category
            : Category::findOrFail($this->route('id')));
    }
}
