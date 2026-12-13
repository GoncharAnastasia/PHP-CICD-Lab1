@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5">
                <h2 class="fw-bold text-center mb-2">
                    NovaShop
                </h2>

                <p class="text-muted text-center mb-4">
                    Створення нового облікового запису
                </p>

                <form method="POST" action="{{ route('register.submit') }}">
                    @csrf

                    <x-form.input
                        name="name"
                        label="Ім'я"
                    />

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

                    <x-form.input
                        name="password_confirmation"
                        label="Підтвердження пароля"
                        type="password"
                    />

                    <button type="submit"
                        class="btn btn-primary w-100 mt-3">
                        Зареєструватися
                    </button>
                </form>

                <div class="text-center mt-4">
                    Вже маєте обліковий запис?
                    <a href="{{ route('login') }}"
                       class="text-decoration-none">
                        Увійти
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection