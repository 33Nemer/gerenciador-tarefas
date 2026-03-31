@extends('layouts.app')
@section('title', 'Tarefas — Gerenciador')
 
@section('content')
 
{{-- Cabeçalho da página --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">
            @if($status === 'pendente')
                <i class="bi bi-clock text-warning me-2"></i>Pendentes
            @elseif($status === 'em_andamento')
                <i class="bi bi-arrow-repeat text-info me-2"></i>Em Andamento
            @elseif($status === 'concluida')
                <i class="bi bi-check-circle text-success me-2"></i>Concluídas
            @else
                <i class="bi bi-list-task text-primary me-2"></i>Todas as Tarefas
            @endif
        </h5>
        <small class="text-muted">{{ $tasks->count() }} tarefa(s)</small>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nova Tarefa
    </a>
</div>
 
{{-- Cards de resumo --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('tasks.index') }}" class="text-decoration-none">
            <div class="card stat-card s-total p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted" style="font-size:.78rem">Total</div>
                        <div class="fs-3 fw-bold text-dark">{{ $counts['total'] }}</div>
                    </div>
                    <i class="bi bi-clipboard-list fs-2 text-secondary opacity-50"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('tasks.index', ['status'=>'pendente']) }}" class="text-decoration-none">
            <div class="card stat-card s-pendente p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted" style="font-size:.78rem">Pendentes</div>
                        <div class="fs-3 fw-bold" style="color:#f59e0b">{{ $counts['pendente'] }}</div>
                    </div>
                    <i class="bi bi-clock fs-2 opacity-40" style="color:#f59e0b"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('tasks.index', ['status'=>'em_andamento']) }}" class="text-decoration-none">
            <div class="card stat-card s-andamento p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted" style="font-size:.78rem">Em Andamento</div>
                        <div class="fs-3 fw-bold" style="color:#06b6d4">{{ $counts['em_andamento'] }}</div>
                    </div>
                    <i class="bi bi-arrow-repeat fs-2 opacity-40" style="color:#06b6d4"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('tasks.index', ['status'=>'concluida']) }}" class="text-decoration-none">
            <div class="card stat-card s-concluida p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted" style="font-size:.78rem">Concluídas</div>
                        <div class="fs-3 fw-bold" style="color:#10b981">{{ $counts['concluida'] }}</div>
                    </div>
                    <i class="bi bi-check-circle fs-2 opacity-40" style="color:#10b981"></i>
                </div>
            </div>
        </a>
    </div>
</div>
 
{{-- Filtro rápido mobile --}}
<div class="d-flex d-md-none gap-2 mb-3 overflow-auto pb-1">
    <a href="{{ route('tasks.index') }}"
       class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline-secondary' }} text-nowrap">Todas</a>
    <a href="{{ route('tasks.index', ['status'=>'pendente']) }}"
       class="btn btn-sm {{ $status==='pendente' ? 'btn-warning' : 'btn-outline-warning' }} text-nowrap">Pendentes</a>
    <a href="{{ route('tasks.index', ['status'=>'em_andamento']) }}"
       class="btn btn-sm {{ $status==='em_andamento' ? 'btn-info' : 'btn-outline-info' }} text-nowrap">Em Andamento</a>
    <a href="{{ route('tasks.index', ['status'=>'concluida']) }}"
       class="btn btn-sm {{ $status==='concluida' ? 'btn-success' : 'btn-outline-success' }} text-nowrap">Concluídas</a>
</div>
 
{{-- Lista de tarefas --}}
@if($tasks->isEmpty())
    <div class="card text-center p-5 text-muted">
        <i class="bi bi-inbox fs-1 mb-3 d-block opacity-40"></i>
        <p class="mb-3">Nenhuma tarefa encontrada.</p>
        <div>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus me-1"></i>Criar tarefa
            </a>
        </div>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light border-bottom">
                    <tr>
                        <th style="width:40px"></th>
                        <th>Título</th>
                        <th class="d-none d-md-table-cell" style="width:130px">Status</th>
                        <th class="d-none d-md-table-cell" style="width:110px">Prioridade</th>
                        <th class="d-none d-lg-table-cell" style="width:120px">Entrega</th>
                        <th style="width:100px" class="text-end pe-3">Ações</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($tasks as $task)
                    <tr class="{{ $task->status === 'concluida' ? 'row-concluida' : '' }}">
 
                        {{-- Botão toggle (checkbox visual) --}}
                        <td class="ps-3">
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn p-0 border-0 bg-transparent lh-1"
                                        title="{{ $task->status === 'concluida' ? 'Reabrir tarefa' : 'Marcar como concluída' }}">
                                    <i class="bi fs-5 {{ $task->status === 'concluida'
                                        ? 'bi-check-circle-fill text-success'
                                        : 'bi-circle text-muted' }}"></i>
                                </button>
                            </form>
                        </td>
 
                        {{-- Título + descrição resumida --}}
                        <td>
                            <a href="{{ route('tasks.show', $task) }}"
                               class="task-title fw-semibold text-dark text-decoration-none">
                                {{ $task->titulo }}
                            </a>
                            @if($task->descricao)
                                <div class="text-muted small text-truncate" style="max-width:300px">
                                    {{ $task->descricao }}
                                </div>
                            @endif
                            {{-- Badges visíveis no mobile --}}
                            <div class="d-md-none mt-1 d-flex gap-1 flex-wrap">
                                <span class="badge bg-{{ $task->status_badge }}">{{ $task->status_label }}</span>
                                <span class="badge badge-{{ $task->prioridade }}">{{ $task->prioridade_label }}</span>
                            </div>
                        </td>
 
                        <td class="d-none d-md-table-cell">
                            <span class="badge bg-{{ $task->status_badge }}">{{ $task->status_label }}</span>
                        </td>
 
                        <td class="d-none d-md-table-cell">
                            <span class="badge badge-{{ $task->prioridade }}">{{ $task->prioridade_label }}</span>
                        </td>
 
                        {{-- Data de entrega --}}
                        <td class="d-none d-lg-table-cell">
                            @if($task->data_entrega)
                                @php $vencida = $task->data_entrega->isPast() && $task->status !== 'concluida'; @endphp
                                <span class="{{ $vencida ? 'text-vencida' : 'text-muted' }} small">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $task->data_entrega->format('d/m/Y') }}
                                    @if($vencida)<i class="bi bi-exclamation-triangle-fill"></i>@endif
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
 
                        {{-- Ações --}}
                        <td class="text-end pe-3">
                            <a href="{{ route('tasks.edit', $task) }}"
                               class="btn btn-outline-secondary btn-sm" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Excluir a tarefa \'{{ $task->titulo }}\'?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
 
@endsection