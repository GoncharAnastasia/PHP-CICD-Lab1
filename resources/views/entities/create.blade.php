@extends('layouts.app')

@section('title', 'Створення запису')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Створення запису</h1>
    <p class="text-muted">
        Розділ: {{ $config['title'] }}
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST"
              action="{{ route('entities.store', $entity) }}">
            @include('entities.form')
        </form>
    </div>
</div>
@endsection