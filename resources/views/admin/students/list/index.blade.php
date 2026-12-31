@extends('layouts._admin.main')

@section('title', 'Listar Matrículas - sgSchool')

@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.css">
<link rel="stylesheet" href="{{ asset('dashboard/assets/css/registration.css') }}">

<style>
    /* Campos do contentor de filtros */
    .registration-page .registration-filters .form-control,
    .registration-page .registration-filters .form-select,
    .registration-page .registration-filters .input-group-text {
        height: 40px;
        font-size: 14px;
        border-radius: 8px;
    }

    .registration-page .registration-filters .form-select {
        text-overflow: ellipsis;
    }

    /* Une o ícone ao campo de pesquisa */
    .registration-page .registration-filters .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .registration-page .registration-filters .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

    /* No telemóvel a pesquisa deixa de ocupar 2 colunas */
    @media (max-width: 767.98px) {
        .registration-page .registration-filters>div[style*="span 2"] {
            grid-column: auto !important;
        }
    }

    /* Esconde "A mostrar 1 até 3 de 3 linhas" */
    .registration-page .pagination-info {
        display: none !important;
    }

    .linha-clicavel {
        cursor: pointer;
    }

    .linha-clicavel:hover {
        background-color: #f4f5ff;
    }

    /* Linha de resumo: escondida no ecrã */
    .registration-page .print-only {
        display: none;
    }

    @media print {

        /* Esconde menu, cabeçalho, rodapé, botões, filtros, paginação e a coluna "Ações" */
        .sidebar,
        .sidebar-overlay,
        .search-backdrop,
        .top-navbar,
        .dashboard-footer,
        .alert,
        /* Precisa deste seletor para vencer o "display: flex !important" do Bootstrap (d-flex) */
        .registration-page .no-print,
        .registration-page .fixed-table-pagination,
        #registrationTable th:last-child,
        #registrationTable td:last-child {
            display: none !important;
        }

        .main-wrapper {
            margin-left: 0 !important;
        }

        .registration-page .dashboard-content {
            padding: 0;
        }

        .registration-page .dashboard-card {
            border: 0;
            box-shadow: none;
        }

        .registration-page .print-only {
            display: block;
        }

        /* Tira a barra de rolagem da tabela */
        .registration-page .fixed-table-container,
        .registration-page .fixed-table-body {
            overflow: visible !important;
            height: auto !important;
        }

        /* Texto longo passa para a linha de baixo, sem cortar na folha */
        #registrationTable td,
        #registrationTable .th-inner {
            white-space: normal !important;
        }
    }
</style>
@endsection

@section('content')
<div class="registration-page">
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>

    {{-- Exigidos pelo script do painel --}}
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')

        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif

                <div class="dashboard-row">
                    @php
                    // Turmas sem repetição, para o filtro
                    $classNames = $registrations->pluck('schoolClass.className')->filter()->unique()->sort();
                    @endphp

                    {{-- 1) Título e total à esquerda, botões à direita (sem cartão) --}}
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h1 class="h3 fw-bold mb-0">Estudantes matriculados</h1>
                                <span class="badge bg-primary-subtle text-primary">
                                    {{ method_exists($registrations, 'total') ? $registrations->total() :
                                    $registrations->count() }}
                                </span>
                            </div>
                            <p class="text-muted mb-0">Gerir as matrículas da instituição</p>
                        </div>

                        <div class="d-flex flex-wrap gap-2 no-print">
                            <a href="{{ route('registrations.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Adicionar Matrícula
                            </a>
                            <button type="button" id="printRegistrations" class="btn btn-outline-secondary"
                                @disabled($registrations->isEmpty())>
                                <i class="bi bi-printer me-2" aria-hidden="true"></i>Imprimir
                            </button>
                        </div>
                    </div>

                    {{-- 2) Contentor dos filtros (separado): curso, turma e pesquisa --}}
                    <div class="dashboard-card mb-3 no-print">
                        <div class="dashboard-grid grid-cols-4 mb-3 registration-filters">
                            <div>
                                <label for="courseFilter" class="form-label small">Curso</label>
                                <select id="courseFilter" class="form-select" aria-label="Filtrar por curso"
                                    @disabled($registrations->isEmpty())>
                                    <option value="">Todos os cursos</option>
                                    @foreach ($courseNames as $courseName)
                                    <option value="{{ $courseName }}">{{ $courseName }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="classFilter" class="form-label small">Turma</label>
                                <select id="classFilter" class="form-select" aria-label="Filtrar por turma"
                                    @disabled($registrations->isEmpty())>
                                    <option value="">Todas as turmas</option>
                                    @foreach ($classNames as $className)
                                    <option value="{{ $className }}">{{ $className }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- A pesquisa ocupa 2 colunas para fechar a linha --}}
                            <div style="grid-column: span 2;">
                                <label for="registrationSearch" class="form-label small">Pesquisa</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"
                                            aria-hidden="true"></i></span>
                                    <input type="search" id="registrationSearch" class="form-control"
                                        placeholder="Pesquisar..." aria-label="Pesquisar matrículas"
                                        @disabled($registrations->isEmpty())>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3) Contentor da tabela (só a tabela) --}}
                    <div class="dashboard-card">
                        {{-- Resumo que só aparece na impressão --}}
                        <p class="print-only px-4 pt-3 mb-0 fw-semibold" id="printSummary"></p>

                        <div class="dashboard-card-body p-0 admin-entity-list-container">
                            @if ($registrations->isEmpty())
                            <div class="px-4 py-5 text-center text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                                <p class="fw-semibold mb-1">Ainda não existem matrículas.</p>
                                <p class="small mb-0">As matrículas realizadas aparecerão aqui.</p>
                            </div>
                            @else
                            {{-- Bootstrap Table: paginação e pesquisa --}}
                            <table id="registrationTable" class="table admin-table table-custom table-striped table-hover align-middle mb-0"
                                data-toggle="table" data-locale="pt-PT"
                                data-classes="table admin-table table-custom table-striped table-hover align-middle mb-0"
                                data-admin-bootstrap-pagination data-pagination="true"
                                data-page-size="10" data-page-list="[10]" data-search="true"
                                data-search-selector="#registrationSearch">
                                <thead>
                                    <tr>
                                        <th scope="col" data-field="fullName">Estudante</th>
                                        <th scope="col" data-field="studentId">N.º estudante</th>
                                        <th scope="col" data-field="course">Curso</th>
                                        <th scope="col" data-field="schoolClass">Turma</th>
                                        <th scope="col" data-field="room">Sala</th>
                                        <th scope="col" data-field="period">Turno</th>
                                        {{-- Manter como última coluna: é escondida na impressão --}}
                                        <th scope="col" data-field="actions" data-searchable="false"
                                            data-halign="center" data-align="center">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($registrations as $registration)
                                    <tr class="linha-clicavel"
                                        data-href="{{ route('registrations.show', $registration->id) }}">
                                        <td class="text-nowrap py-2">
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($registration->fullName ?? 'Estudante') }}&background=6366f1&color=fff"
                                                    alt="{{ $registration->fullName ?? 'Estudante' }}"
                                                    class="student-avatar rounded-circle me-2"
                                                    style="width: 32px; height: 32px; object-fit: cover;" loading="lazy"
                                                    decoding="async">
                                                <span class="student-name">{{ $registration->fullName ?? '—' }}</span>
                                            </div>
                                        </td>
                                        <td class="text-nowrap py-2">{{ $registration->studentId ?? '—' }}</td>
                                        <td class="text-nowrap py-2">{{ $registration->course?->courseName ?? '—' }}
                                        </td>
                                        <td class="text-nowrap py-2">{{ $registration->schoolClass?->className ?? '—' }}
                                        </td>
                                        <td class="text-nowrap py-2">{{ $registration->schoolClass?->room?->designation
                                            ?? '—' }}</td>
                                        <td class="text-nowrap py-2">{{
                                            \App\Models\Registration::SHIFTS[$registration->period ?? ''] ??
                                            $registration->period ?? '—' }}</td>
                                        <td class="text-center text-nowrap py-2">
                                            <x-admin.action-menu>
                                                <li>
                                                    <a class="dropdown-item item-view"
                                                        href="{{ route('registrations.show', $registration) }}">
                                                        <i class="bi bi-eye me-2" aria-hidden="true"></i>Detalhes
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item item-edit"
                                                        href="{{ route('registrations.edit', $registration) }}">
                                                        <i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('registrations.destroy', $registration) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Eliminar esta matrícula?');">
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
                                </tbody>
                            </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/locale/bootstrap-table-pt-PT.min.js"></script>

<script>
    const table = $('#registrationTable');
    const registrationsTableBody = document.querySelector('#registrationTable tbody');

    if (table.length) {
        if (registrationsTableBody) {
            // Reaplica o destino quando a pesquisa ou paginação recria as linhas.
            table.on('post-body.bs.table', function () {
                registrationsTableBody.querySelectorAll('tr').forEach(function (linha) {
                    const detailsLink = linha.querySelector('td:last-child a');
                    if (detailsLink) {
                        linha.classList.add('linha-clicavel');
                        linha.dataset.href = detailsLink.href;
                    }
                });
            });

            registrationsTableBody.addEventListener('click', function (e) {
                const linha = e.target.closest('tr.linha-clicavel');
                if (!linha || !registrationsTableBody.contains(linha)) { return; }
                if (e.target.closest('.btn-action, .dropdown, .dropdown-menu, a, button, form, td:last-child')) { return; }
                window.location.href = linha.dataset.href;
            });
        }

        // Filtros por curso e turma
        $('#courseFilter, #classFilter').on('change', function () {
            const active = {};

            $.each({ course: '#courseFilter', schoolClass: '#classFilter' }, function (field, selector) {
                const value = $(selector).val();
                // Codifica o texto para coincidir com o HTML da célula
                if (value) active[field] = $('<div>').text(value).html();
            });

            table.bootstrapTable('filterBy', active);
            table.bootstrapTable('selectPage', 1);
        });

        // Antes de imprimir: mostra todas as linhas e escreve o resumo
        $(window).on('beforeprint', function () {
            table.bootstrapTable('togglePagination');

            const course = $('#courseFilter').val() || 'Todos os cursos';
            const schoolClass = $('#classFilter').val() || 'Todas as turmas';
            const total = table.bootstrapTable('getData').length;

            $('#printSummary').text(`Curso: ${course} — Turma: ${schoolClass} — ${total} estudante(s)`);
        });

        // Depois de imprimir: volta a paginar
        $(window).on('afterprint', () => table.bootstrapTable('togglePagination'));

        $('#printRegistrations').on('click', () => window.print());
    }
</script>
@endsection