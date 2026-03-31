@extends('layouts.app')
@section('title', $task->titulo . ' — Gerenciador')
 
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
 
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h5 class="fw-bold mb-0">
                <i class="bi bi-eye text-info me-2"></i>Detalhes da Tarefa
            </h5>
        </div>
 
        <div class="card p-4">
 
            {{-- Título e badges --}}
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <h5 class="fw-bold mb-0 {{ $task->status === 'concluida' ? 'text-decoration-line-through text-muted' : '' }}">
                    {{ $task->titulo }}
                </h5>
                <div class="d-flex gap-1 flex-shrink-0">
                    <span class="badge bg-{{ $task->status_badge }}">{{ $task->status_label }}</span>
                    <span class="badge badge-{{ $task->prioridade }}">{{ $task->prioridade_label }}</span>
                </div>
            </div>
 
            {{-- Descrição --}}
            @if($task->descricao)
            <div class="mb-3">
                <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.5px">Descrição</label>
                <p class="mb-0" style="white-space:pre-wrap">{{ $task->descricao }}</p>
            </div>
            <hr>
            @endif
 
            {{-- Meta info --}}
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <div class="bg-light rounded p-3">
                        <div class="small text-muted mb-1">Data de Entrega</div>
                        @if($task->data_entrega)
                            @php $vencida = $task->data_entrega->isPast() && $task->status !== 'concluida'; @endphp
                            <div class="fw-semibold {{ $vencida ? 'text-danger' : '' }}">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $task->data_entrega->format('d/m/Y') }}
                                @if($vencida)
                                    <span class="small">(vencida)</span>
                                @endif
                            </div>
                        @else
                            <div class="text-muted small">Sem prazo</div>
                        @endif
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-light rounded p-3">
                        <div class="small text-muted mb-1">Criada em</div>
                        <div class="fw-semibold">
                            <i class="bi bi-clock me-1"></i>
                            {{ $task->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
 
            {{-- Ações --}}
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
 
                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                    @csrf @method('PATCH')
                    @if($task->status === 'concluida')
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reabrir
                        </button>
                    @else
                        <button class="btn btn-success btn-sm">
                            <i class="bi bi-check2 me-1"></i>Marcar como Concluída
                        </button>
                    @endif
                </form>
 
                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                      class="ms-auto"
                      onsubmit="return confirm('Excluir esta tarefa?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Excluir
                    </button>
                </form>
            </div>
        </div>
 
    </div>
</div>
@endsection