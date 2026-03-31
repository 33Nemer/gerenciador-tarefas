@extends('layouts.app')
@section('title', 'Editar Tarefa — Gerenciador')
 
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
 
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h5 class="fw-bold mb-0">
                <i class="bi bi-pencil text-warning me-2"></i>Editar Tarefa
            </h5>
        </div>
 
        <div class="card p-4">
            <form action="{{ route('tasks.update', $task) }}" method="POST" novalidate>
                @csrf
                @method('PUT')
 
                {{-- Título --}}
                <div class="mb-3">
                    <label for="titulo" class="form-label fw-semibold">
                        Título <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="titulo" name="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $task->titulo) }}"
                           autofocus>
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
 
                {{-- Descrição --}}
                <div class="mb-3">
                    <label for="descricao" class="form-label fw-semibold">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="3"
                              class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $task->descricao) }}</textarea>
                    @error('descricao')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
 
                {{-- Status + Prioridade --}}
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="status" class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select id="status" name="status"
                                class="form-select @error('status') is-invalid @enderror">
                            <option value="pendente"     {{ old('status',$task->status) === 'pendente'     ? 'selected':'' }}>Pendente</option>
                            <option value="em_andamento" {{ old('status',$task->status) === 'em_andamento' ? 'selected':'' }}>Em Andamento</option>
                            <option value="concluida"    {{ old('status',$task->status) === 'concluida'    ? 'selected':'' }}>Concluída</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
 
                    <div class="col-6">
                        <label for="prioridade" class="form-label fw-semibold">
                            Prioridade <span class="text-danger">*</span>
                        </label>
                        <select id="prioridade" name="prioridade"
                                class="form-select @error('prioridade') is-invalid @enderror">
                            <option value="baixa" {{ old('prioridade',$task->prioridade) === 'baixa' ? 'selected':'' }}>Baixa</option>
                            <option value="media" {{ old('prioridade',$task->prioridade) === 'media' ? 'selected':'' }}>Média</option>
                            <option value="alta"  {{ old('prioridade',$task->prioridade) === 'alta'  ? 'selected':'' }}>Alta</option>
                        </select>
                        @error('prioridade')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
 
                {{-- Data de entrega --}}
                <div class="mb-4">
                    <label for="data_entrega" class="form-label fw-semibold">Data de Entrega</label>
                    <input type="date" id="data_entrega" name="data_entrega"
                           class="form-control @error('data_entrega') is-invalid @enderror"
                           value="{{ old('data_entrega', $task->data_entrega?->format('Y-m-d')) }}">
                    @error('data_entrega')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
 
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-check2 me-1"></i>Atualizar
                    </button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-4">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
 
        {{-- Botão excluir fora do form principal --}}
        <div class="text-end mt-3">
            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                  onsubmit="return confirm('Excluir esta tarefa permanentemente?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i>Excluir tarefa
                </button>
            </form>
        </div>
 
    </div>
</div>
@endsection