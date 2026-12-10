@extends('layouts.app')

@section('title', 'Редагування товару')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Редагування товару</h1>
    <p class="text-muted">
        Оновлення інформації про товар №{{ $product->id }}
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('products.update', $product->id) }}">
            @method('PUT')
            @include('products.form')
        </form>
    </div>
</div>
@endsection