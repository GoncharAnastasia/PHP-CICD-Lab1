<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = Category::withCount('products')
            ->with('products')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $categories,
        ], 200);
    }
}
