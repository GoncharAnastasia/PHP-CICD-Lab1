@extends('layouts.app')

@section('title', $config['title'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="fw-bold">{{ $config['title'] }}</h1>
        <p class="text-muted mb-0">Панель управління NovaShop</p>
    </div>

    <a href="{{ route('entities.create', $entity) }}" class="btn btn-primary">
        + Створити запис
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>

                        @foreach($config['fields'] as $label)
                            <th>{{ $label }}</th>
                        @endforeach

                        <th>Дії</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="fw-bold">#{{ $item->id }}</td>

                            @foreach($config['fields'] as $field => $label)
                                <td>
                                    @if(in_array($field, ['amount', 'total_amount']))
                                        {{ number_format($item->$field, 2, '.', ' ') }} грн
                                    @elseif($field === 'role')
                                        {{ $item->$field === 'admin' ? 'Адміністратор' : 'Покупець' }}
                                    @else
                                        {{ $item->$field ?? '—' }}
                                    @endif
                                </td>
                            @endforeach

                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('entities.show', [$entity, $item->id]) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Перегляд
                                    </a>

                                    @unless($entity === 'payments' && $item->status === 'paid')
                                        <a href="{{ route('entities.edit', [$entity, $item->id]) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            Редагувати
                                        </a>
                                    @endunless

                                    @unless(
                                        ($entity === 'users' && $item->id === auth()->id()) ||
                                        ($entity === 'payments' && $item->status === 'paid') ||
                                        ($entity === 'deliveries' && $item->status === 'delivered')
                                    )
                                        <form method="POST"
                                              action="{{ route('entities.destroy', [$entity, $item->id]) }}"
                                              onsubmit="return confirm('Ви впевнені, що хочете видалити цей запис?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Видалити
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($config['fields']) + 2 }}"
                                class="text-center text-muted py-4">
                                Записи відсутні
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