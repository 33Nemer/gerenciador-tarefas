@extends('layouts.app')
@section('title', 'Criar Conta — Gerenciador')
 
@section('content')
<div class="auth-card">
    <div class="text-center mb-4">
        <i class="bi bi-person-plus auth-icon"></i>
        <h2 class="fw-bold mt-2 mb-1">Criar Conta</h2>
        <p class="text-muted small">Preencha os dados para se cadastrar no Gerenciador</p>
    </div>
 
    <div class="card p-4">
        <form action="{{ route('register') }}" method="POST" novalidate>
            @csrf
 
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nome completo</label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Seu nome"
                       autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
 
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">E-mail</label>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="seu@email.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
 
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Senha</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Mínimo 6 caracteres">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
 
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Confirmar senha</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control"
                       placeholder="Repita a senha">
            </div>
 
            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                <i class="bi bi-person-check me-2"></i>Criar Conta
            </button>
        </form>
    </div>
 
    <p class="text-center mt-3 text-muted small">
        Já tem conta?
        <a href="{{ route('login') }}" class="text-primary fw-semibold">Fazer login</a>
    </p>
</div>
@endsection