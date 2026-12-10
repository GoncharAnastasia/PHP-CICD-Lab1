@extends('layouts.app')

@section('title', 'Редагування запису')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold">Редагування запису #{{ $item->id }}</h1>
    <p class="text-muted">
        Розділ: {{ $config['title'] }}
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST"
              action="{{ route('entities.update', [$entity, $item->id]) }}">
            @method('PUT')
            @include('entities.form')
        </form>
    </div>
</div>
@endsection