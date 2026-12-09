@extends('layouts.main')

@section('title', 'Listar Matrículas - sgSchool')
@section('language', 'pt-PT')

@section('head')

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.css">
<style>
    #registrationTable th,
    #registrationTable td {

        padding: 1rem 1.25rem;
        vertical-align: middle;
    }


    #registrationTable thead th .th-inner {
        padding: 0;
    }

    #registrationTable thead th {
        white-space: nowrap;
        color: #475569;
        font-size: .82rem;
    }

    #registrationTable tbody td {
        color: #334155;
    }

    .registration-list-card {

        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
    }

    .registration-name {
        color: #172033;
        font-weight: 600;
    }


    .registration-list-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: .5rem;
    }

    .registration-search {
        width: 280px;
        max-width: 100%;
    }

    .registration-course-filter {
        width: 220px;
        max-width: 100%;
    }

    @media (max-width: 767.98px) {

        .registration-list-controls,
        .registration-search,
        .registration-course-filter {
            width: 100%;
        }
    }

    .registration-list-card .fixed-table-pagination {
        padding: 0 1.5rem 1rem;
    }

    .registration-list-card .fixed-table-pagination .pagination-info {
        display: none;
    }

    #registrationTable .dropdown-menu {
        padding: .375rem
    }

    #registrationTable .dropdown-item {
        border-radius: 6px;
        padding: .5rem .75rem;
        transition: background-color .15s ease, transform .15s ease
    }

    /* Hover de Detalhes e Editar */
    #registrationTable .dropdown-menu .dropdown-item:hover,
    #registrationTable .dropdown-menu .dropdown-item:focus {
        background-color: #cbd5e1 !important;
        transform: translateX(3px)
    }

    /* Hover de Eliminar (vermelho claro) */
    #registrationTable .dropdown-menu .dropdown-item.text-danger:hover,
    #registrationTable .dropdown-menu .dropdown-item.text-danger:focus {
        background-color: #fecaca !important
    }

    @media print {

        .sidebar,
        .sidebar-overlay,
        .top-navbar,
        .dashboard-footer,
        .alert,
        .no-print,
        .fixed-table-toolbar,
        .fixed-table-pagination,
        #registrationTable th:last-child,
        #registrationTable td:last-child {
            display: none !important;
        }

        body {
            background: #fff;
        }

        .main-wrapper {
            margin-left: 0 !important;
        }

        .registration-list-card {
            border: 0;
            box-shadow: none;
        }

        html,
        body,
        .main-wrapper,
        .dashboard-content,
        .registration-list-card,
        .registration-list-card .bootstrap-table,
        .registration-list-card .fixed-table-container,
        .registration-list-card .fixed-table-body {
            overflow: visible !important;
            height: auto !important;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        #registrationTable {
            width: 100% !important;
        }

        #registrationTable th,
        #registrationTable td {
            padding: .4rem .3rem;
            white-space: normal !important;
            font-size: .75rem;
        }
    }
</style>
@endsection

@section('content')
<a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

@include('layouts.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Listar Matrículas</h1>
                    <p class="text-muted mb-0">Consultar e gerir as matrículas dos estudantes.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 no-print">
                    <a href="{{ route('registrations.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Adicionar Matrícula
                    </a>
                    <button type="button" id="printRegistrations" class="btn btn-outline-primary"
                        @disabled($registrations->isEmpty())>
                        <i class="bi bi-printer me-1" aria-hidden="true"></i>Imprimir
                    </button>
                </div>
            </div>

            @php
            $shiftLabels = ['manha' => 'Manhã', 'tarde' => 'Tarde', 'noite' => 'Noite'];
            $classNames = $registrations->pluck('schoolClass.className')->filter()->unique()->sort();
            @endphp

            <div class="registration-list-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-4">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="mb-0">Estudantes matriculados</h5>
                        <span class="badge bg-primary-subtle text-primary">
                            {{ method_exists($registrations, 'total') ? $registrations->total() :
                            $registrations->count() }}
                        </span>
                    </div>

                    <div class="registration-list-controls no-print">
                        <div class="input-group registration-search">
                            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                            <input type="search" id="registrationSearch" class="form-control"
                                placeholder="Pesquisar matrículas..." aria-label="Pesquisar matrículas"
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
                    </div>
                </div>

                @if ($registrations->isEmpty())
                <div class="py-4 text-center text-muted">Nenhuma matrícula encontrada.</div>
                @else
                <table class="table table-hover align-middle mb-0" id="registrationTable" data-toggle="table"
                    data-classes="table table-hover align-middle mb-0" data-locale="pt-PT" data-pagination="true"
                    data-page-size="10" data-page-list="[10, 25, 50]" data-search="true"
                    data-search-selector="#registrationSearch">
                    <thead>
                        <tr>
                            <th scope="col" data-field="fullName">Estudante</th>
                            <th scope="col" data-field="studentId">N.º estudante</th>
                            <th scope="col" data-field="course">Curso</th>
                            <th scope="col" data-field="schoolClass">Turma</th>
                            <th scope="col" data-field="academicYear">Ano lectivo</th>
                            <th scope="col" data-field="room">Sala</th>
                            <th scope="col" data-field="period">Turno</th>
                            <th scope="col" data-field="actions" data-searchable="false" data-class="no-print">Acções
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $registration)
                        <tr>
                            <td class="registration-name">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($registration->fullName ?? 'Estudante') }}&background=6366f1&color=fff"
                                        alt="" class="rounded-circle me-2"
                                        style="width: 32px; height: 32px; object-fit: cover;" loading="lazy"
                                        decoding="async">
                                    <span>{{ $registration->fullName ?? '—' }}</span>
                                </div>
                            </td>
                            <td>{{ $registration->studentId ?? '—' }}</td>
                            <td>{{ $registration->course?->courseName ?? '—' }}</td>
                            <td>{{ $registration->schoolClass?->className ?? '—' }}</td>
                            <td>{{ $registration->academicYear?->designation ?? '—' }}</td>
                            <td>{{ $registration->room?->designation ?? '—' }}</td>
                            <td>{{ $shiftLabels[$registration->period ?? ''] ?? $registration->period ?? '—' }}</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'
                                        aria-expanded="false" aria-label="Mais opções da matrícula">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('registrations.show', $registration) }}">
                                                <i class="bi bi-eye me-2"></i>Detalhes
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('registrations.edit', $registration) }}">
                                                <i class="bi bi-pencil me-2"></i>Editar
                                            </a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <form action="{{ route('registrations.destroy', $registration) }}"
                                                method="POST" onsubmit="return confirm('Eliminar esta matrícula?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i>Eliminar
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>

            @if (method_exists($registrations, 'links'))
            <div class="mt-4 d-flex justify-content-center no-print">
                {{ $registrations->links() }}
            </div>
            @endif
        </div>
    </main>

    @include('layouts.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/locale/bootstrap-table-pt-PT.min.js"></script>

<script>
    const printButton = document.getElementById('printRegistrations');
    const courseFilter = document.getElementById('courseFilter');
    const classFilter = document.getElementById('classFilter');
    const table = $('#registrationTable');

    // Só liga os eventos quando existe tabela (há matrículas)
    if (table.length) {
        // Aplica os filtros de curso e turma em conjunto
        function applyFilters() {
            // Escapa o valor para coincidir com o HTML da célula (ex.: nomes com "&")
            const escapeHtml = value => $('<div>').text(value).html();
            const filters = {};

            if (courseFilter.value) filters.course = escapeHtml(courseFilter.value);
            if (classFilter.value) filters.schoolClass = escapeHtml(classFilter.value);

            table.bootstrapTable('filterBy', filters);
        }

        courseFilter.addEventListener('change', applyFilters);
        classFilter.addEventListener('change', applyFilters);

        // Antes de imprimir mostra todas as linhas; depois volta à paginação
        window.addEventListener('beforeprint', function () { table.bootstrapTable('togglePagination'); });
        window.addEventListener('afterprint', function () { table.bootstrapTable('togglePagination'); });

        printButton.addEventListener('click', function () { window.print(); });
    }
</script>
@endsection