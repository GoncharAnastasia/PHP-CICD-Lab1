@extends('layouts.app')

@section('title', 'Головна сторінка')

@section('content')
<div class="hero mb-5">
    <span class="badge bg-light text-primary mb-3">NOVASHOP · 2026</span>
    <h1 class="display-4 fw-bold">Керуй магазином легко.</h1>
    <p class="lead mb-4">
        Сучасна система управління інтернет-магазином електроніки.
        Товари, категорії та замовлення в одному місці.
    </p>
    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg me-2">
        Перейти до каталогу
    </a>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-lg">
        Категорії
    </a>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card p-4">
            <p class="text-muted">Товари в каталозі</p>
            <h2 class="display-5 fw-bold text-primary">{{ $productsCount }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <p class="text-muted">Категорії товарів</p>
            <h2 class="display-5 fw-bold text-primary">{{ $categoriesCount }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <p class="text-muted">Замовлення</p>
            <h2 class="display-5 fw-bold text-primary">{{ $ordersCount }}</h2>
        </div>
    </div>
</div>

<div class="card p-4">
    <h3 class="fw-bold">Про систему</h3>
    <p class="text-muted mb-0">
        NovaShop розроблено на базі Laravel із використанням
        шаблонізатора Blade, Eloquent ORM, Bootstrap 5
        та архітектури MVC.
    </p>
</div>
@endsection