@extends('layouts.app')

@section('title', 'Вхід до системи')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5">

                <h2 class="fw-bold text-center mb-2">
                    NovaShop
                </h2>

                <p class="text-muted text-center mb-4">
                    Вхід до панелі адміністратора
                </p>

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <x-form.input
                        name="email"
                        label="Електронна пошта"
                        type="email"
                    />

                    <x-form.input
                        name="password"
                        label="Пароль"
                        type="password"
                    />

                    <button type="submit"
                        class="btn btn-primary w-100 mt-3">
                        Увійти
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('home') }}"
                       class="text-decoration-none">
                        Повернутися на головну
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection