<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProductInput',
    required: ['name', 'category_id', 'sku', 'price', 'stock'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Swagger Laptop'),
        new OA\Property(property: 'category_id', type: 'integer', example: 1),
        new OA\Property(property: 'sku', type: 'string', example: 'API-LAB8-001'),
        new OA\Property(property: 'description', type: 'string', example: 'Тестовий товар REST API'),
        new OA\Property(property: 'price', type: 'number', example: 25000),
        new OA\Property(property: 'stock', type: 'integer', example: 5),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
    ]
)]
class ApiEndpoints
{
    #[OA\Post(
        path: '/api/v1/register',
        summary: 'Реєстрація нового користувача',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'API User'),
                    new OA\Property(property: 'email', type: 'string', example: 'api@example.com'),
                    new OA\Property(property: 'password', type: 'string', example: 'NovaShop2026!'),
                    new OA\Property(property: 'password_confirmation', type: 'string', example: 'NovaShop2026!'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Користувача створено, токен отримано'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
            new OA\Response(response: 429, description: 'Забагато запитів'),
        ]
    )]
    public function register(): void {}

    #[OA\Post(
        path: '/api/v1/login',
        summary: 'Вхід та отримання токена Sanctum',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', example: 'owner@example.com'),
                    new OA\Property(property: 'password', type: 'string', example: 'NovaShop2026!'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Успішний вхід та отримання токена'),
            new OA\Response(response: 422, description: 'Некоректні облікові дані'),
            new OA\Response(response: 429, description: 'Забагато запитів'),
        ]
    )]
    public function login(): void {}

    #[OA\Post(
        path: '/api/v1/logout',
        summary: 'Вихід та відкликання токена',
        security: [['bearerAuth' => []]],
        tags: ['Authentication'],
        responses: [
            new OA\Response(response: 200, description: 'Успішний вихід'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
        ]
    )]
    public function logout(): void {}

    #[OA\Get(
        path: '/api/v1/user',
        summary: 'Інформація про поточного користувача',
        security: [['bearerAuth' => []]],
        tags: ['Authentication'],
        responses: [
            new OA\Response(response: 200, description: 'Дані користувача'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
        ]
    )]
    public function user(): void {}

    #[OA\Get(
        path: '/api/v1/products',
        summary: 'Отримання списку товарів',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Список товарів із пагінацією'),
        ]
    )]
    public function index(): void {}

    #[OA\Get(
        path: '/api/v1/products/{product}',
        summary: 'Перегляд окремого товару',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(
                name: 'product',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Інформація про товар'),
            new OA\Response(response: 404, description: 'Товар не знайдено'),
        ]
    )]
    public function show(): void {}

    #[OA\Post(
        path: '/api/v1/products',
        summary: 'Створення нового товару',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/ProductInput')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Товар успішно створено'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(): void {}

    #[OA\Put(
        path: '/api/v1/products/{product}',
        summary: 'Оновлення власного товару',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(
                name: 'product',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/ProductInput')
        ),
        responses: [
            new OA\Response(response: 200, description: 'Товар успішно оновлено'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
            new OA\Response(response: 403, description: 'Користувач не є власником товару'),
            new OA\Response(response: 404, description: 'Товар не знайдено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function update(): void {}

    #[OA\Delete(
        path: '/api/v1/products/{product}',
        summary: 'Видалення власного товару',
        security: [['bearerAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(
                name: 'product',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Товар успішно видалено'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
            new OA\Response(response: 403, description: 'Користувач не є власником товару'),
            new OA\Response(response: 404, description: 'Товар не знайдено'),
            new OA\Response(response: 409, description: 'Товар пов’язаний із замовленнями або кошиками'),
        ]
    )]
    public function destroy(): void {}
}
