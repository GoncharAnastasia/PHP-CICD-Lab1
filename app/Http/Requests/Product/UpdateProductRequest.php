<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Models\Product;

class UpdateProductRequest extends StoreProductRequest
{
    public function authorize(): bool
    {
        $product = $this->route('product');

        return $product instanceof Product
            && ($this->user()?->can('update', $product) ?? false);
    }

    public function rules(): array
    {
        return $this->productRules($this->route('product'));
    }
}
