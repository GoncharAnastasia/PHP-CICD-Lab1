<?php

namespace App\Http\Requests\Category;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return $this->categoryRules();
    }

    protected function categoryRules(?Category $category = null): array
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

    public function messages(): array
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
