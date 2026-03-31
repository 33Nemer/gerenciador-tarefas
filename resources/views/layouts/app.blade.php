<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gerenciador')</title>
 
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
 
    <style>
        :root {
            --sidebar-width: 220px;
        }
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
        }
 
        /* ── Navbar ── */
        .navbar {
            background: #1a56db !important;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: .3px;
        }
 
        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            min-height: calc(100vh - 56px);
            background: #fff;
            border-right: 1px solid #e5e7eb;
            padding: 1rem .75rem;
            position: sticky;
            top: 56px;
            height: calc(100vh - 56px);
            overflow-y: auto;
        }
        .sidebar .nav-link {
            color: #374151;
            border-radius: 8px;
            padding: .5rem .85rem;
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            transition: background .15s;
        }
        .sidebar .nav-link:hover   { background: #f3f4f6; color: #1a56db; }
        .sidebar .nav-link.active  { background: #eff6ff; color: #1a56db; font-weight: 600; }
        .sidebar .section-label {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #9ca3af;
            padding: .75rem .85rem .25rem;
        }
 
        /* ── Cards ── */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
        }
 
        /* ── Stat cards ── */
        .stat-card { border-left: 4px solid; }
        .stat-card.s-total    { border-color: #6b7280; }
        .stat-card.s-pendente { border-color: #f59e0b; }
        .stat-card.s-andamento{ border-color: #06b6d4; }
        .stat-card.s-concluida{ border-color: #10b981; }
 
        /* ── Prioridade badges ── */
        .badge-alta   { background: #ef4444 !important; }
        .badge-media  { background: #f59e0b !important; }
        .badge-baixa  { background: #10b981 !important; }
 
        /* ── Linha concluída ── */
        .row-concluida td { opacity: .55; }
        .row-concluida td:first-child,
        .row-concluida td:last-child { opacity: 1; }
        .row-concluida .task-title  { text-decoration: line-through; }
 
        /* ── Vencida ── */
        .text-vencida { color: #ef4444; font-weight: 600; }
 
        /* ── Auth pages ── */
        .auth-card { max-width: 420px; margin: 5rem auto; }
        .auth-icon { font-size: 2.8rem; color: #1a56db; }
    </style>
 
    @yield('styles')
</head>
<body>
 
{{-- ─────────────── Navbar ─────────────── --}}
<nav class="navbar navbar-dark sticky-top">
    <div class="container-fluid px-3">
        <a class="navbar-brand" href="{{ route('tasks.index') }}">
            <i class="bi bi-check2-square me-2"></i>Gerenciador
        </a>
 
        @auth
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-white opacity-75 small d-none d-md-flex align-items-center gap-1">
                <i class="bi bi-person-circle"></i>
                {{ Auth::user()->name }}
            </span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-outline-light">
                    <i class="bi bi-box-arrow-right me-1"></i>Sair
                </button>
            </form>
        </div>
        @endauth
    </div>
</nav>
 
{{-- ─────────────── Layout ─────────────── --}}
<div class="d-flex">
 
    {{-- Sidebar (só para usuários logados) --}}
    @auth
    <aside class="sidebar d-none d-md-block flex-shrink-0">
        <p class="section-label">Filtros</p>
        <ul class="nav flex-column gap-1">
            <li>
                <a href="{{ route('tasks.index') }}"
                   class="nav-link {{ request()->routeIs('tasks.index') && !request('status') ? 'active' : '' }}">
                    <i class="bi bi-list-task"></i> Todas
                </a>
            </li>
            <li>
                <a href="{{ route('tasks.index', ['status' => 'pendente']) }}"
                   class="nav-link {{ request('status') === 'pendente' ? 'active' : '' }}">
                    <i class="bi bi-clock"></i> Pendentes
                </a>
            </li>
            <li>
                <a href="{{ route('tasks.index', ['status' => 'em_andamento']) }}"
                   class="nav-link {{ request('status') === 'em_andamento' ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i> Em Andamento
                </a>
            </li>
            <li>
                <a href="{{ route('tasks.index', ['status' => 'concluida']) }}"
                   class="nav-link {{ request('status') === 'concluida' ? 'active' : '' }}">
                    <i class="bi bi-check-circle"></i> Concluídas
                </a>
            </li>
        </ul>
 
        <p class="section-label mt-3">Ações</p>
        <ul class="nav flex-column gap-1">
            <li>
                <a href="{{ route('tasks.create') }}" class="nav-link">
                    <i class="bi bi-plus-circle"></i> Nova Tarefa
                </a>
            </li>
        </ul>
    </aside>
    @endauth
 
    {{-- Conteúdo principal --}}
    <main class="flex-grow-1 p-4" style="min-width:0">
 
        {{-- Flash messages --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
 
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
 
        @yield('content')
    </main>
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>