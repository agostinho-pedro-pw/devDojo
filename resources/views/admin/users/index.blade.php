@extends('layouts._admin.main')

@section('title', 'Listar Utilizadores - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        background: #f5f7fa;
        font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif;
    }

    .sidebar {
        z-index: 1040;
        background: #1f2937;
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
    }

    .main-wrapper {
        min-height: 100vh;
        margin-left: 260px;
        transition: margin-left .3s;
    }

    .top-navbar {
        background: #fff;
        height: 60px;
        padding: 0 1rem;
        box-shadow: 0 1px 3px #0000001a;
    }

    .dashboard-content {
        padding: 24px;
    }

    .dashboard-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a;
    }

    .user-filters .form-control,
    .user-filters .input-group-text {
        height: 40px;
        font-size: 14px;
    }

    .user-filters .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .user-filters .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

    @media (max-width: 767.98px) {
        .dashboard-content {
            padding: 16px;
        }

        .user-filters>div[style*="span 2"] {
            grid-column: auto !important;
        }
    }

    #userTable.table-hover tbody tr {
        transition: background-color .15s ease;
    }

    #userTable.table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }

    @media print {
        .sidebar,
        .sidebar-overlay,
        .search-backdrop,
        .top-navbar,
        .dashboard-footer,
        .alert,
        .no-print,
        #userNoResults,
        #userTable th:last-child,
        #userTable td:last-child {
            display: none !important;
        }

        body {
            background: #fff;
        }

        .main-wrapper {
            margin-left: 0 !important;
        }

        .dashboard-content {
            padding: 0;
        }

        .dashboard-card {
            border: 0;
            box-shadow: none;
        }
    }
</style>
@endsection

@section('content')
<a href="#main-content" class="visually-hidden-focusable">
    Saltar para o conteúdo principal
</a>

<div class="search-backdrop" id="searchBackdrop"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

@include('layouts._admin.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts._admin.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h1 class="h3 fw-bold mb-0">Listar Utilizadores</h1>
                        <span class="badge bg-primary-subtle text-primary">
                            {{ $users->total() }}
                        </span>
                    </div>
                    <p class="text-muted mb-0">Gerir os utilizadores do sistema</p>
                </div>

                <div class="d-flex flex-wrap gap-2 no-print">
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>
                        Adicionar Utilizador
                    </a>

                    <button type="button" class="btn btn-outline-secondary" onclick="window.print()"
                        @disabled($users->isEmpty())>
                        <i class="bi bi-printer me-2" aria-hidden="true"></i>
                        Imprimir
                    </button>
                </div>
            </div>

            <div class="dashboard-card mb-3 no-print">
                <div class="dashboard-grid grid-cols-4 mb-3 user-filters">
                    <div style="grid-column: span 2;">
                        <label for="userSearch" class="form-label small">Pesquisa</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </span>
                            <input type="search" id="userSearch" class="form-control"
                                placeholder="Pesquisar utilizadores..." aria-label="Pesquisar utilizadores"
                                @disabled($users->isEmpty())>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                @if ($users->isEmpty())
                    <div class="px-4 py-5 text-center text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                        <p class="fw-semibold mb-0">Ainda não existem utilizadores.</p>
                    </div>
                @else
                    <div class="table-responsive admin-entity-list-container">
                        <table class="table table-custom table-hover align-middle mb-0" id="userTable">
                            <thead>
                                <tr>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Perfil</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col" class="text-center">Ações</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="fw-semibold py-2">{{ $user->name }}</td>
                                        <td class="py-2">{{ $user->username }}</td>
                                        <td class="py-2">
                                            <span class="badge bg-primary-subtle text-primary">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="py-2">
                                            @if ($user->email_verified_at)
                                                <span class="badge bg-success-subtle text-success">Verificado</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">Pendente</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap py-2">
                                            <x-admin.action-menu>
                                                <li>
                                                    <a class="dropdown-item item-view"
                                                        href="{{ route('users.show', $user) }}">
                                                        <i class="bi bi-eye me-2" aria-hidden="true"></i>Detalhes
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item item-edit"
                                                        href="{{ route('users.edit', $user) }}">
                                                        <i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                        onsubmit="return confirm('Eliminar este utilizador?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="dropdown-item item-delete text-danger">
                                                            <i class="bi bi-trash me-2" aria-hidden="true"></i>Eliminar
                                                        </button>
                                                    </form>
                                                </li>
                                            </x-admin.action-menu>
                                        </td>
                                    </tr>
                                @endforeach

                                <tr id="userNoResults" hidden>
                                    <td colspan="5" class="text-center text-muted py-4">Nenhum registo encontrado</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="mt-3 no-print">{{ $users->links() }}</div>
        </div>
    </main>

    @include('layouts._admin.footer')
</div>

<script>
    const userSearch = document.getElementById('userSearch');

    if (userSearch) {
        userSearch.addEventListener('input', function () {
            const text = this.value.toLowerCase();
            let visibleRows = 0;

            document.querySelectorAll('#userTable tbody tr:not(#userNoResults)').forEach(function (row) {
                row.hidden = !row.textContent.toLowerCase().includes(text);

                if (!row.hidden) {
                    visibleRows++;
                }
            });

            document.getElementById('userNoResults').hidden = visibleRows > 0;
        });
    }
</script>
@endsection
