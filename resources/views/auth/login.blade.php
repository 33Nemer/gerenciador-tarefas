@extends('layouts.app')
@section('title', 'Login — Gerenciador')
 
@section('content')
<div class="auth-card">
    <div class="text-center mb-4">
        <i class="bi bi-check2-square auth-icon"></i>
        <h2 class="fw-bold mt-2 mb-1">Gerenciador</h2>
        <p class="text-muted small">Entre na sua conta para continuar</p>
    </div>
 
    <div class="card p-4">
        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf
 
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">E-mail</label>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="seu@email.com"
                       autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
 
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Senha</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
 
            <div class="mb-4 d-flex align-items-center justify-content-between">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Lembrar de mim</label>
                </div>
            </div>
 
            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
            </button>
        </form>
    </div>
 
    <p class="text-center mt-3 text-muted small">
        Não tem conta?
        <a href="{{ route('register') }}" class="text-primary fw-semibold">Criar conta</a>
    </p>
</div>
@endsection
