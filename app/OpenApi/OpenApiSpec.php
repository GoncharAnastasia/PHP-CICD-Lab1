<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'NovaShop REST API',
    description: 'Документація REST API системи NovaShop. Лабораторна робота №8. Автентифікація Laravel Sanctum та авторизація ProductPolicy.'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Локальний сервер NovaShop'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum Token'
)]
#[OA\Tag(
    name: 'Authentication',
    description: 'Реєстрація, вхід та вихід користувачів'
)]
#[OA\Tag(
    name: 'Products',
    description: 'Управління товарами NovaShop'
)]
class OpenApiSpec {}
