@extends('layouts._admin.main')

@section('title', 'Listar Departamentos - sgSchool')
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
        padding: 0
    }

    body {
        background: #f5f7fa;
        font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif
    }

    .sidebar {
        z-index: 1040;
        background: #1f2937;
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0
    }

    .main-wrapper {
        min-height: 100vh;
        margin-left: 260px;
        transition: margin-left .3s
    }

    .top-navbar {
        background: #fff;
        height: 60px;
        padding: 0 1rem;
        box-shadow: 0 1px 3px #0000001a
    }

    .dashboard-content {
        padding: 24px
    }

    .dashboard-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a
    }

    /* Hover das linhas da tabela */
    #departmentTable.table-hover tbody tr {
        transition: background-color .15s ease
    }

    #departmentTable.table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05)
    }

    /* Botões de ação (detalhes, editar, eliminar) */
    #departmentTable .btn-action {
        width: 34px;
        height: 34px;
        padding: 0;
        margin: 0 .125rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .15s ease, color .15s ease
    }

    #departmentTable .btn-view {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd
    }

    #departmentTable .btn-view:hover {
        background-color: #0d6efd;
        color: #fff
    }

    #departmentTable .btn-edit {
        background-color: rgba(255, 193, 7, 0.18);
        color: #b58105
    }

    #departmentTable .btn-edit:hover {
        background-color: #ffc107;
        color: #212529
    }

    #departmentTable .btn-delete {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545
    }

    #departmentTable .btn-delete:hover {
        background-color: #dc3545;
        color: #fff
    }

    /* Impressão: esconde tudo o que não é a lista (menu, topo, rodapé, botões, paginação, ações) */
    @media print {

        .sidebar,
        .sidebar-overlay,
        .search-backdrop,
        .top-navbar,
        .dashboard-footer,
        .alert,
        .no-print,
        #noResultsRow,
        #departmentTable th:last-child,
        #departmentTable td:last-child {
            display: none !important
        }

        body {
            background: #fff
        }

        .main-wrapper {
            margin-left: 0 !important
        }

        .dashboard-content {
            padding: 0
        }

        .dashboard-card {
            border: 0;
            box-shadow: none
        }
    }
</style>
@endsection

@section('content')
<a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
<div class="search-backdrop" id="searchBackdrop"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

@include('layouts._admin.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts._admin.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            {{--Alerta , com bootstrap--}}
            @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            {{-- Título da página --}}
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Listar Departamentos</h1>
                <p class="text-muted mb-0">Gerir os departamentos da instituição.</p>
            </div>

            <div class="dashboard-card">
                {{-- Cabeçalho do cartão: título, total, pesquisa, imprimir e adicionar departamento --}}
                <div class="dashboard-card-header py-4 px-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0">Departamentos registados</h5>

                            <span class="badge bg-primary-subtle text-primary">{{ $departments->count() }}</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2 no-print">
                            {{-- Pesquisa: filtra as linhas da tabela (script no fim da página) --}}
                            <input type="search" id="departmentSearch" class="form-control"
                                placeholder="Pesquisar departamentos..." aria-label="Pesquisar departamentos"
                                style="width: 260px" @disabled($departments->isEmpty())>

                            {{-- Imprime a lista de departamentos --}}
                            <button type="button" class="btn btn-outline-primary" onclick="window.print()"
                                @disabled($departments->isEmpty())>
                                <i class="bi bi-printer me-1" aria-hidden="true"></i>Imprimir
                            </button>

                            {{-- Criar novo departamento --}}
                            <a href="{{ route('departments.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus me-1" aria-hidden="true"></i>Adicionar Departamento
                            </a>
                        </div>
                    </div>
                </div>

                <div class="admin-entity-list-container">
                {{-- Estado vazio: quando não há departamentos --}}
                @if ($departments->isEmpty())
                <div class="py-4 text-center text-muted">Nenhum departamento encontrado.</div>
                @else
                {{-- Tabela de departamentos --}}
                <table class="table table-custom table-hover align-middle mb-0" id="departmentTable">
                    {{-- Títulos das colunas --}}
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Código</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Descrição</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Uma linha por departamento --}}
                        @foreach ($departments as $department)
                        <tr>
                            <td class="py-2">{{ $department->department_id }}</td>
                            <td class="py-2">
                                <span class="badge bg-primary-subtle text-primary">{{ $department->department_code
                                    }}</span>
                            </td>
                            <td class="fw-semibold py-2">{{ $department->department_name }}</td>
                            <td class="text-muted py-2">{{ $department->description ?: '—' }}</td>

                            {{-- Ações: Detalhes, Editar e Eliminar --}}
                            <td class="text-center text-nowrap py-2">
                                {{-- Ver detalhes do departamento --}}
                                <a class="btn-action btn-view" href="{{ route('departments.show', $department) }}"
                                    title="Detalhes" aria-label="Detalhes">
                                    <i aria-hidden="true" class="bi bi-eye"></i>
                                </a>

                                {{-- Editar departamento --}}
                                <a class="btn-action btn-edit" href="{{ route('departments.edit', $department) }}"
                                    title="Editar" aria-label="Editar">
                                    <i aria-hidden="true" class="bi bi-pencil"></i>
                                </a>

                                {{-- Eliminar departamento (DELETE com confirmação) --}}
                                <form class="d-inline" action="{{ route('departments.destroy', $department) }}"
                                    method="POST" onsubmit="return confirm('Eliminar este departamento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Eliminar"
                                        aria-label="Eliminar">
                                        <i aria-hidden="true" class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                        {{-- Mensagem mostrada quando a pesquisa não encontra nenhum departamento --}}
                        <tr id="noResultsRow" hidden>
                            <td colspan="5" class="text-center text-muted py-4">Nenhum registo encontrado</td>
                        </tr>
                    </tbody>
                </table>
                @endif
                </div>
            </div>
        </div>
    </main>

    @include('layouts._admin.footer')
</div>

{{-- Pesquisa: mostra só as linhas que contêm o texto escrito --}}
<script>
    const departmentSearch = document.getElementById('departmentSearch');

    departmentSearch.addEventListener('input', function () {
        const text = this.value.toLowerCase();
        let visibleRows = 0;

        document.querySelectorAll('#departmentTable tbody tr:not(#noResultsRow)').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(text);

            if (!row.hidden) {
                visibleRows++;
            }
        });

        // Mostra a mensagem apenas quando nenhuma linha corresponde à pesquisa
        document.getElementById('noResultsRow').hidden = visibleRows > 0;
    });
</script>
@endsection