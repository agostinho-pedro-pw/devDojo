@extends('layouts._admin.main')

@section('title', 'Listar Anos Letivos - sgSchool')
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

    /* Campo de pesquisa: altura 40px e cantos arredondados */
    .academicyear-filters .form-control,
    .academicyear-filters .input-group-text {
        height: 40px;
        font-size: 14px
    }

    .academicyear-filters .input-group-text {
        border-radius: 8px 0 0 8px
    }

    .academicyear-filters .input-group .form-control {
        border-radius: 0 8px 8px 0
    }

    /* No telemóvel a pesquisa deixa de ocupar 2 colunas */
    @media (max-width: 767.98px) {
        .dashboard-content {
            padding: 16px
        }

        .academicyear-filters>div[style*="span 2"] {
            grid-column: auto !important
        }
    }

    /* Hover das linhas da tabela */
    #academicYearTable.table-hover tbody tr {
        transition: background-color .15s ease
    }

    #academicYearTable.table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05)
    }

    .linha-clicavel {
        cursor: pointer
    }

    #academicYearTable.table-hover tbody tr.linha-clicavel:hover {
        background-color: #f4f5ff
    }

    /* Botões de ação (detalhes, editar, eliminar) */
    #academicYearTable .btn-action {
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

    #academicYearTable .btn-view {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd
    }

    #academicYearTable .btn-view:hover {
        background-color: #0d6efd;
        color: #fff
    }

    #academicYearTable .btn-edit {
        background-color: rgba(255, 193, 7, 0.18);
        color: #b58105
    }

    #academicYearTable .btn-edit:hover {
        background-color: #ffc107;
        color: #212529
    }

    #academicYearTable .btn-delete {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545
    }

    #academicYearTable .btn-delete:hover {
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
        #academicYearTable th:last-child,
        #academicYearTable td:last-child {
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

            {{-- 1) Título e total à esquerda, botões à direita (sem cartão) --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h1 class="h3 fw-bold mb-0">Listar Anos Letivos</h1>
                        <span class="badge bg-primary-subtle text-primary">{{ $academicYears->count() }}</span>
                    </div>
                    <p class="text-muted mb-0">Gerir os anos letivos da instituição</p>
                </div>

                <div class="d-flex flex-wrap gap-2 no-print">
                    {{-- Criar novo ano letivo --}}
                    <a href="{{ route('academicYears.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Adicionar Ano Letivo
                    </a>

                    {{-- Imprime a lista de anos letivos --}}
                    <button type="button" class="btn btn-outline-secondary" onclick="window.print()"
                        @disabled($academicYears->isEmpty())>
                        <i class="bi bi-printer me-2" aria-hidden="true"></i>Imprimir
                    </button>
                </div>
            </div>

            {{-- 2) Contentor do filtro (separado): pesquisa --}}
            <div class="dashboard-card mb-3 no-print">
                <div class="dashboard-grid grid-cols-4 mb-3 academicyear-filters">
                    {{-- A pesquisa ocupa 2 colunas --}}
                    <div style="grid-column: span 2;">
                        <label for="academicYearSearch" class="form-label small">Pesquisa</label>

                        {{-- Pesquisa: filtra as linhas da tabela (script no fim da página) --}}
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </span>
                            <input type="search" id="academicYearSearch" class="form-control"
                                placeholder="Pesquisar anos letivos..." aria-label="Pesquisar anos letivos"
                                @disabled($academicYears->isEmpty())>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3) Contentor da tabela (só a tabela) --}}
            <div class="dashboard-card">
                {{-- Estado vazio: quando não há anos letivos --}}
                @if ($academicYears->isEmpty())
                <div class="py-4 text-center text-muted">Nenhum ano letivo encontrado.</div>
                @else
                {{-- Tabela de anos letivos --}}
                <table class="table table-custom table-hover align-middle mb-0" id="academicYearTable">
                    {{-- Títulos das colunas --}}
                    <thead>
                        <tr>
                            <th scope="col">Designação</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Uma linha por ano letivo --}}
                        @foreach ($academicYears as $academicYear)
                        <tr class="linha-clicavel"
                            data-href="{{ route('academicYears.show', $academicYear) }}">
                            <td class="fw-semibold py-2">{{ $academicYear->designation }}</td>

                            {{-- Ações: Detalhes, Editar e Eliminar --}}
                            <td class="text-center text-nowrap py-2">
                                {{-- Ver detalhes do ano letivo --}}
                                <a class="btn-action btn-view" href="{{ route('academicYears.show', $academicYear) }}"
                                    title="Detalhes" aria-label="Detalhes">
                                    <i aria-hidden="true" class="bi bi-eye"></i>
                                </a>

                                {{-- Editar ano letivo --}}
                                <a class="btn-action btn-edit" href="{{ route('academicYears.edit', $academicYear) }}"
                                    title="Editar" aria-label="Editar">
                                    <i aria-hidden="true" class="bi bi-pencil"></i>
                                </a>

                                {{-- Eliminar ano letivo (DELETE com confirmação) --}}
                                <form class="d-inline" action="{{ route('academicYears.destroy', $academicYear) }}"
                                    method="POST" onsubmit="return confirm('Eliminar este ano letivo?');">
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

                        {{-- Mensagem mostrada quando a pesquisa não encontra nenhum ano letivo --}}
                        <tr id="noResultsRow" hidden>
                            <td colspan="4" class="text-center text-muted py-4">Nenhum registo encontrado</td>
                        </tr>
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </main>

    @include('layouts._admin.footer')
</div>

{{-- Pesquisa: mostra só as linhas que contêm o texto escrito --}}
<script>
    const academicYearSearch = document.getElementById('academicYearSearch');

    academicYearSearch.addEventListener('input', function () {
        const text = this.value.toLowerCase();
        let visibleRows = 0;

        document.querySelectorAll('#academicYearTable tbody tr:not(#noResultsRow)').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(text);

            if (!row.hidden) {
                visibleRows++;
            }
        });

        // Mostra a mensagem apenas quando nenhuma linha corresponde à pesquisa
        document.getElementById('noResultsRow').hidden = visibleRows > 0;
    });

    var academicYearTableBody = document.querySelector('#academicYearTable tbody');
    if (academicYearTableBody) {
        academicYearTableBody.addEventListener('click', function (e) {
            // Mantém os controlos da coluna de ações independentes da linha.
            if (e.target.closest('.btn-action, .dropdown, .dropdown-menu, a, button, form')) return;
            var linha = e.target.closest('tr.linha-clicavel');
            if (linha) window.location.href = linha.dataset.href;
        });
    }
</script>
@endsection