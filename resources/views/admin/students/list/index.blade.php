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
    /* ===== ECRÃ ===== */

    /* Filtros alinhados à direita, por baixo do título */
    .registration-page .registration-list-controls {
        display: flex !important;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end !important;
        gap: .5rem;
        width: 100%;
        margin: 0 !important;
    }

    /* Largura da pesquisa e do filtro de cursos */
    .registration-page .registration-search {
        flex: 0 1 340px !important;
        width: 340px !important;
    }

    .registration-page #courseFilter {
        flex: 0 1 260px !important;
        width: 260px !important;
        text-overflow: ellipsis;
    }

    /* Esconde "A mostrar 1 até 3 de 3 linhas" */
    .registration-page .pagination-info {
        display: none !important;
    }

    /* Linha de resumo: escondida no ecrã */
    .registration-page .print-only {
        display: none;
    }

    /* ===== IMPRESSÃO (igual à lista de inscrições) ===== */
    @media print {

        /* Esconde menu, cabeçalho, rodapé, botões, paginação e a coluna "Ações" */
        .sidebar,
        .sidebar-overlay,
        .search-backdrop,
        .top-navbar,
        .dashboard-footer,
        .alert,
        /* Botões e filtros: precisa deste seletor para vencer o "display: flex !important" do ecrã */
        .registration-page .no-print,
        .registration-page .registration-list-controls,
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

                    <div class="d-flex justify-content-end mb-3 no-print">
                        <a href="{{ route('registrations.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus me-1" aria-hidden="true"></i>Adicionar Matrícula
                        </a>
                    </div>

                    <div class="dashboard-card">
                        {{-- Título, total e filtros --}}
                        <div class="dashboard-card-header py-4 px-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="mb-0">Estudantes matriculados</h5>
                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ method_exists($registrations, 'total') ? $registrations->total() :
                                        $registrations->count() }}
                                    </span>
                                </div>

                                <div class="registration-list-controls no-print">
                                    <div class="input-group registration-search">
                                        <span class="input-group-text"><i class="bi bi-search"
                                                aria-hidden="true"></i></span>
                                        <input type="search" id="registrationSearch" class="form-control"
                                            placeholder="Pesquisar..." aria-label="Pesquisar matrículas"
                                            @disabled($registrations->isEmpty())>
                                    </div>

                                    <select id="courseFilter" class="form-select registration-course-filter"
                                        aria-label="Filtrar por curso" @disabled($registrations->isEmpty())>
                                        <option value="">Todos os cursos</option>
                                        @foreach ($courseNames as $courseName)
                                        <option value="{{ $courseName }}">{{ $courseName }}</option>
                                        @endforeach
                                    </select>

                                    <select id="classFilter" class="form-select registration-course-filter"
                                        aria-label="Filtrar por turma" @disabled($registrations->isEmpty())>
                                        <option value="">Todas as turmas</option>
                                        @foreach ($classNames as $className)
                                        <option value="{{ $className }}">{{ $className }}</option>
                                        @endforeach
                                    </select>

                                    <button type="button" id="printRegistrations" class="btn btn-outline-primary"
                                        @disabled($registrations->isEmpty())>
                                        <i class="bi bi-printer me-1" aria-hidden="true"></i>Imprimir
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Resumo que só aparece na impressão --}}
                        <p class="print-only px-4 pt-3 mb-0 fw-semibold" id="printSummary"></p>

                        <div class="dashboard-card-body p-0">
                            @if ($registrations->isEmpty())
                            <div class="px-4 py-5 text-center text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                                <p class="fw-semibold mb-1">Ainda não existem matrículas.</p>
                                <p class="small mb-0">As matrículas realizadas aparecerão aqui.</p>
                            </div>
                            @else
                            {{-- Bootstrap Table: paginação e pesquisa --}}
                            <table id="registrationTable" class="table table-custom table-hover align-middle mb-0"
                                data-toggle="table" data-locale="pt-PT"
                                data-classes="table table-custom table-hover align-middle mb-0" data-pagination="true"
                                data-page-size="10" data-page-list="[10, 25, 50]" data-search="true"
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
                                    <tr>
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
                                            <a class="btn-action btn-view"
                                                href="{{ route('registrations.show', $registration) }}" title="Detalhes"
                                                aria-label="Detalhes">
                                                <i aria-hidden="true" class="bi bi-eye"></i>
                                            </a>
                                            <a class="btn-action btn-edit"
                                                href="{{ route('registrations.edit', $registration) }}" title="Editar"
                                                aria-label="Editar">
                                                <i aria-hidden="true" class="bi bi-pencil"></i>
                                            </a>
                                            <form class="d-inline"
                                                action="{{ route('registrations.destroy', $registration) }}"
                                                method="POST" onsubmit="return confirm('Eliminar esta matrícula?');">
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

    if (table.length) {
        // Filtros por curso e turma
        $('#courseFilter, #classFilter').on('change', function () {
            const active = {};

            $.each({ course: '#courseFilter', schoolClass: '#classFilter' }, function (field, selector) {
                const value = $(selector).val();
                // Codifica o texto para coincidir com o HTML da célula
                if (value) active[field] = $('<div>').text(value).html();
            });

            table.bootstrapTable('filterBy', active);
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