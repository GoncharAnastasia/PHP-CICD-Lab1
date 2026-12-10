@extends('layouts.app')

@section('title', 'Редагування категорії')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Редагування категорії</h1>
    <p class="text-muted">
        Оновлення інформації про категорію №{{ $category->id }}
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('categories.update', $category->id) }}">
            @method('PUT')
            @include('categories.form')
        </form>
    </div>
</div>
@endsection