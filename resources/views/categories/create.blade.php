@extends('layouts.app')

@section('title', 'Додавання категорії')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Додавання категорії</h1>
    <p class="text-muted">Створення нової категорії товарів NovaShop</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('categories.store') }}">
            @include('categories.form')
        </form>
    </div>
</div>
@endsection