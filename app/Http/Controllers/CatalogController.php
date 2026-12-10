<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function categories(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'Ноутбуки',
                'Смартфони',
                'Аксесуари',
            ],
        ], 200);
    }
}
