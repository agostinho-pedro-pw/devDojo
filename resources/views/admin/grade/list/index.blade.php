@extends('layouts._admin.main')

@section('title', 'Listar Classes - sgSchool')
@section('language', 'pt-PT')

@section('head')

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<link rel="stylesheet" href="{{ asset('dashboard/assets/css/grade.css')}}">

<style>
    /* Campo de pesquisa: altura 40px e cantos arredondados */
    .class-filters .form-control,
    .class-filters .input-group-text {
        height: 40px;
        font-size: 14px;
    }

    .class-filters .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .class-filters .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

    .linha-clicavel {
        cursor: pointer;
    }

    #classTable.table-hover tbody tr.linha-clicavel:hover {
        background-color: #f4f5ff;
    }

    /* No telemóvel a pesquisa deixa de ocupar 2 colunas */
    @media (max-width: 767.98px) {
        .class-filters>div[style*="span 2"] {
            grid-column: auto !important;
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
                        <h1 class="h3 fw-bold mb-0">Listar Classes</h1>
                        <span class="badge bg-primary-subtle text-primary">{{ $classLevels->count() }}</span>
                    </div>
                    <p class="text-muted mb-0">Gerir as classes</p>
                </div>

                <div class="d-flex flex-wrap gap-2 no-print">
                    {{-- Criar nova classe --}}
                    <a href="{{ route('classes.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Adicionar Classe
                    </a>

                    {{-- Imprime a lista de classes --}}
                    <a href="{{ route('classes.pdf', request()->query()) }}" target="_blank" rel="noopener"
                        data-pdf-filters="{{ json_encode(['search' => '#classSearch']) }}"
                        class="btn btn-outline-secondary {{ $classLevels->isEmpty() ? 'disabled' : '' }}"
                        @if ($classLevels->isEmpty()) aria-disabled="true" tabindex="-1" @endif>
                        <i class="bi bi-printer me-2" aria-hidden="true"></i>Imprimir
                    </a>
                </div>
            </div>

            {{-- 2) Contentor do filtro (separado): pesquisa --}}
            <div class="dashboard-card mb-3 no-print">
                <div class="dashboard-grid grid-cols-4 mb-3 class-filters">
                    {{-- A pesquisa ocupa 2 colunas --}}
                    <div style="grid-column: span 2;">
                        <label for="classSearch" class="form-label small">Pesquisa</label>

                        {{-- Pesquisa: filtra as linhas da tabela (script no fim da página) --}}
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </span>
                            <input type="search" id="classSearch" class="form-control"
                                placeholder="Pesquisar classes..." aria-label="Pesquisar classes"
                                @disabled($classLevels->isEmpty())>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3) Contentor da tabela (só a tabela) --}}
            <div class="dashboard-card admin-entity-list-container">
                {{-- Estado vazio: quando não há classes --}}
                @if ($classLevels->isEmpty())
                <div class="py-4 text-center text-muted">Nenhuma classe encontrada.</div>
                @else
                {{-- Tabela de classes --}}
                <table class="table admin-table table-custom table-striped table-hover align-middle mb-0" id="classTable"
                    data-admin-client-pagination data-search-input="#classSearch"
                    data-pagination-empty="#noResultsRow">
                    {{-- Títulos das colunas --}}
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome da Classe</th>
                            <th scope="col">Descrição</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Uma linha por classe --}}
                        @foreach ($classLevels as $classLevel)
                        <tr class="linha-clicavel" data-href="{{ route('classes.show', $classLevel) }}">
                            <td class="py-2">{{ $classLevel->classLevelId }}</td>
                            <td class="fw-semibold py-2">{{ $classLevel->classLevelName }}</td>
                            <td class="text-muted py-2">{{ $classLevel->description }}</td>

                            {{-- Ações: Detalhes, Editar e Eliminar --}}
                            <td class="text-center text-nowrap py-2">
                                <x-admin.action-menu>
                                    <li>
                                        <a class="dropdown-item item-view" href="{{ route('classes.show', $classLevel) }}">
                                            <i class="bi bi-eye me-2" aria-hidden="true"></i>Detalhes
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item item-edit" href="{{ route('classes.edit', $classLevel) }}">
                                            <i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('classes.destroy', $classLevel) }}" method="POST"
                                            onsubmit="return confirm('Eliminar esta classe?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item item-delete text-danger">
                                                <i class="bi bi-trash me-2" aria-hidden="true"></i>Eliminar
                                            </button>
                                        </form>
                                    </li>
                                </x-admin.action-menu>
                            </td>
                        </tr>
                        @endforeach

                        {{-- Mensagem mostrada quando a pesquisa não encontra nenhuma classe --}}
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
    const classSearch = document.getElementById('classSearch');

    classSearch.addEventListener('input', function () {
        const text = this.value.toLowerCase();
        let visibleRows = 0;

        document.querySelectorAll('#classTable tbody tr:not(#noResultsRow)').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(text);

            if (!row.hidden) {
                visibleRows++;
            }
        });

        // Mostra a mensagem apenas quando nenhuma linha corresponde à pesquisa
        document.getElementById('noResultsRow').hidden = visibleRows > 0;
    });

    var classTableBody = document.querySelector('#classTable tbody');
    if (classTableBody) {
        classTableBody.addEventListener('click', function (e) {
            // Mantém os controlos da coluna de ações independentes da linha.
            if (e.target.closest('.btn-action, .dropdown, .dropdown-menu, a, button, form')) return;
            var linha = e.target.closest('tr.linha-clicavel');
            if (linha) window.location.href = linha.dataset.href;
        });
    }
</script>
@include('pdf.search-link-script')
@endsection