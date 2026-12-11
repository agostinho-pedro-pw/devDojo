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
    .registration-page .dashboard-content {
        padding: 24px;
    }

    /* Filtros numa linha própria, por baixo do título */
    .registration-page .registration-list-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
        padding-top: 16px;
        border-top: 1px solid rgba(128, 128, 128, 0.2);
    }

    .registration-page .registration-search {
        flex: 1 1 260px;
        width: auto;
    }

    .registration-page .registration-course-filter {
        flex: 0 0 200px;
        width: 200px;
    }

    .registration-page .registration-list-controls .form-control,
    .registration-page .registration-list-controls .form-select,
    .registration-page .registration-list-controls .input-group-text,
    .registration-page .registration-list-controls .btn {
        height: 40px;
        font-size: 14px;
        border-radius: 8px;
    }

    /* Une o ícone ao campo de pesquisa */
    .registration-page .registration-search .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .registration-page .registration-search .form-control {
        border-radius: 0 8px 8px 0;
    }

    /* Espaço nas laterais da tabela e da paginação */
    .registration-page #registrationTable th:first-child,
    .registration-page #registrationTable td:first-child {
        padding-left: 24px;
    }

    .registration-page .fixed-table-pagination {
        padding: 0 24px 16px;
    }

    @media (max-width: 767.98px) {
        .registration-page .dashboard-content {
            padding: 16px;
        }

        .registration-page .registration-search,
        .registration-page .registration-course-filter,
        .registration-page .registration-list-controls .btn {
            flex: 1 1 100%;
            width: 100%;
        }
    }

    /* Impressão */
    @media print {

        .sidebar,
        .sidebar-overlay,
        .search-backdrop,
        .top-navbar,
        .dashboard-footer,
        .alert,
        .no-print,
        .fixed-table-pagination,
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
    }
</style>
@endsection

@section('content')
<div class="registration-page">
    {{-- Acessibilidade: saltar para o conteúdo principal --}}
    <a href="#main-content" class="visually-hidden-focusable">
        Saltar para o conteúdo principal
    </a>

    {{-- Elementos exigidos pelo script do painel (pesquisa e sidebar) --}}
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Barra lateral --}}
    @include('layouts.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        {{-- Cabeçalho superior: botão do menu --}}
        @include('layouts.header')

        {{-- Conteúdo principal --}}
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                {{-- Mensagem de sucesso vinda do controller --}}
                @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
                @endif

                <div class="dashboard-row">
                    @php
                    $classNames = $registrations->pluck('schoolClass.className')->filter()->unique()->sort();
                    @endphp

                    {{-- Adicionar matrícula --}}
                    <div class="d-flex justify-content-end mb-3 no-print">
                        <a href="{{ route('registrations.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus me-1" aria-hidden="true"></i>Adicionar Matrícula
                        </a>
                    </div>

                    <div class="dashboard-card">
                        {{-- Cabeçalho do cartão: título, total, pesquisa, filtros e imprimir --}}
                        <div class="dashboard-card-header py-4 px-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                {{-- Título e total de matrículas --}}
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="mb-0">Estudantes matriculados</h5>

                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ method_exists($registrations, 'total') ? $registrations->total() :
                                        $registrations->count() }}
                                    </span>
                                </div>

                                {{-- Pesquisa, filtros e ações da lista --}}
                                <div class="registration-list-controls no-print">
                                    <div class="input-group registration-search">
                                        <span class="input-group-text"><i class="bi bi-search"
                                                aria-hidden="true"></i></span>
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

                                    <button type="button" id="printRegistrations" class="btn btn-outline-primary"
                                        @disabled($registrations->isEmpty())>
                                        <i class="bi bi-printer me-1" aria-hidden="true"></i>Imprimir
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="dashboard-card-body p-0">
                            {{-- Estado vazio: quando não há matrículas --}}
                            @if ($registrations->isEmpty())
                            <div class="px-4 py-5 text-center">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                                    <p class="fw-semibold mb-1">Ainda não existem matrículas.</p>
                                    <p class="small mb-0">
                                        As matrículas realizadas aparecerão aqui.
                                    </p>
                                </div>
                            </div>
                            @else
                            {{-- Datatable de matrículas (pesquisa e paginação) --}}
                            <table id="registrationTable" class="table table-custom table-hover align-middle mb-0"
                                data-toggle="table" data-theme="bootstrap5" data-locale="pt-PT"
                                data-classes="table table-custom table-hover align-middle mb-0" data-pagination="true"
                                data-page-size="10" data-page-list="[10, 25, 50]" data-search="true"
                                data-search-selector="#registrationSearch">
                                {{-- Títulos das colunas --}}
                                <thead>
                                    <tr>
                                        <th scope="col" data-field="fullName">Estudante</th>
                                        <th scope="col" data-field="studentId">N.º estudante</th>
                                        <th scope="col" data-field="course">Curso</th>
                                        <th scope="col" data-field="schoolClass">Turma</th>
                                        <th scope="col" data-field="room">Sala</th>
                                        <th scope="col" data-field="period">Turno</th>
                                        <th scope="col" data-field="actions" data-searchable="false"
                                            data-switchable="false" data-halign="center" data-align="center">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {{-- Uma linha por matrícula --}}
                                    @foreach ($registrations as $registration)
                                    <tr>
                                        {{-- Estudante: avatar redondo e pequeno + nome --}}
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
                                        <td class="text-nowrap py-2">{{
                                            $registration->schoolClass?->room?->designation ?? '—' }}</td>
                                        <td class="text-nowrap py-2">{{
                                            \App\Models\Registration::SHIFTS[$registration->period ?? ''] ??
                                            $registration->period ?? '—' }}</td>

                                        {{-- Ações: Detalhes, Editar e Eliminar --}}
                                        <td class="text-center text-nowrap py-2">
                                            {{-- Ver detalhes da matrícula --}}
                                            <a class="btn-action btn-view"
                                                href="{{ route('registrations.show', $registration) }}" title="Detalhes"
                                                aria-label="Detalhes">
                                                <i aria-hidden="true" class="bi bi-eye"></i>
                                            </a>

                                            {{-- Editar matrícula --}}
                                            <a class="btn-action btn-edit"
                                                href="{{ route('registrations.edit', $registration) }}" title="Editar"
                                                aria-label="Editar">
                                                <i aria-hidden="true" class="bi bi-pencil"></i>
                                            </a>

                                            {{-- Eliminar matrícula (DELETE com confirmação) --}}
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

                    @if (method_exists($registrations, 'links'))
                    <div class="mt-4 d-flex justify-content-center no-print">
                        {{ $registrations->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </main>

        {{-- Rodapé --}}
        @include('layouts.footer')
    </div>
</div>

{{-- Scripts da datatable (jQuery + Bootstrap Table + tradução pt-PT) --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/locale/bootstrap-table-pt-PT.min.js"></script>

<script>
    const printButton = document.getElementById('printRegistrations');
    const courseFilter = document.getElementById('courseFilter');
    const classFilter = document.getElementById('classFilter');
    const table = $('#registrationTable');

    
    if (table.length) {
        
        function applyFilters() {

            const escapeHtml = value => $('<div>').text(value).html();
            const filters = {};

            if (courseFilter.value) filters.course = escapeHtml(courseFilter.value);
            if (classFilter.value) filters.schoolClass = escapeHtml(classFilter.value);

            table.bootstrapTable('filterBy', filters);
        }

        courseFilter.addEventListener('change', applyFilters);
        classFilter.addEventListener('change', applyFilters);

        window.addEventListener('beforeprint', function () { table.bootstrapTable('togglePagination'); });
        window.addEventListener('afterprint', function () { table.bootstrapTable('togglePagination'); });

        printButton.addEventListener('click', function () { window.print(); });
    }
</script>
@endsection