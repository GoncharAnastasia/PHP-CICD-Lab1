@extends('layouts.app')

@section('title', 'Додавання товару')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Додавання товару</h1>
    <p class="text-muted">Створення нового товару в каталозі NovaShop</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('products.form.store') }}">
            @include('products.form')
        </form>
    </div>
</div>
@endsection