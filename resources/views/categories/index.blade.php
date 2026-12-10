@extends('layouts.app')

@section('title', 'Категорії товарів')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">Категорії товарів</h1>
        <p class="text-muted mb-0">Управління категоріями NovaShop</p>
    </div>

    @if(auth()->user()?->role === 'admin')
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Додати категорію
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Назва категорії</th>
                        <th>Ідентифікатор</th>
                        <th>Кількість товарів</th>
                        <th>Статус</th>
                        <th>Дії</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge bg-success">Активна</span>
                                @else
                                    <span class="badge bg-secondary">Неактивна</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('categories.show', $category->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Перегляд
                                    </a>

                                    @if(auth()->user()?->role === 'admin')
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Редагувати
                                        </a>

                                        <form method="POST"
                                              action="{{ route('categories.destroy', $category->id) }}"
                                              onsubmit="return confirm('Видалити категорію?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger">
                                                Видалити
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Категорії відсутні
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection