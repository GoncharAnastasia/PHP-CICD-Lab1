<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Product::class) ?? false;
    }

    public function rules(): array
    {
        return $this->productRules();
    }

    protected function productRules(?Product $product = null): array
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

    public function messages(): array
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
