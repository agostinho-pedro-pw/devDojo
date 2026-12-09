@extends('layouts.main')

@section('title', 'Candidaturas de Matrícula')

@section('language', 'pt-PT')

@section('head')



<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.css">

<style>
    /* Espaçamento da página */
    .enrollment-page .dashboard-content {
        padding: 24px;
    }

    @media (max-width: 575.98px) {
        .enrollment-page .dashboard-content {
            padding: 16px;
        }
    }

    /* Hover das linhas da tabela */
    .enrollment-page .table-hover tbody tr {
        transition: background-color .15s ease;
    }

    .enrollment-page .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }

    /* Botões de ação (detalhes, aceitar, eliminar) */
    .enrollment-page .btn-action {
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
        transition: background-color .15s ease, color .15s ease;
    }

    /* Detalhes: azul */
    .enrollment-page .btn-view {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }

    .enrollment-page .btn-view:hover {
        background-color: #0d6efd;
        color: #fff;
    }

    /* Aceitar: verde */
    .enrollment-page .btn-accept {
        background-color: rgba(25, 135, 84, 0.1);
        color: #198754;
    }

    .enrollment-page .btn-accept:hover {
        background-color: #198754;
        color: #fff;
    }

    /* Eliminar: vermelho */
    .enrollment-page .btn-delete {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }

    .enrollment-page .btn-delete:hover {
        background-color: #dc3545;
        color: #fff;
    }

    /* Datatable: espaçamento da barra de ferramentas e da paginação dentro do cartão */
    .enrollment-page .fixed-table-toolbar {
        padding: 0 1.5rem;
    }

    /* Mantém pesquisa, filtro e impressão alinhados no cabeçalho. */
    .enrollment-page .enrollment-list-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: .5rem;
    }

    .enrollment-page .enrollment-search {
        width: 280px;
        max-width: 100%;
    }

    .enrollment-page .enrollment-course-filter {
        width: 220px;
        max-width: 100%;
    }

    @media (max-width: 767.98px) {
        .enrollment-page .enrollment-list-controls {
            width: 100%;
            justify-content: stretch;
        }

        .enrollment-page .enrollment-search,
        .enrollment-page .enrollment-course-filter {
            width: 100%;
        }
    }

    .enrollment-page .fixed-table-pagination {
        padding: 0 1.5rem 1rem;
    }

    .enrollment-page .fixed-table-pagination .pagination-info {
        display: none;
    }

    .enrollment-page .print-only {
        display: none;
    }

    @media print {

        .sidebar,
        .sidebar-overlay,
        .search-backdrop,
        .top-navbar,
        .dashboard-footer,
        .alert,
        .no-print,
        .fixed-table-toolbar,
        .fixed-table-pagination,
        #enrollmentsTable th:last-child,
        #enrollmentsTable td:last-child {
            display: none !important;
        }

        body {
            background: #fff;
        }

        .main-wrapper {
            margin-left: 0 !important;
        }

        .enrollment-page .dashboard-content {
            padding: 0;
        }

        .dashboard-card {
            border: 0;
            box-shadow: none;
        }

        .enrollment-page .print-only {
            display: block !important;
            margin: 0 0 1rem;
        }

        .enrollment-page .dashboard-card-header .badge {
            display: none !important;
        }

        html,
        body,
        .main-wrapper,
        .enrollment-page,
        .enrollment-page .dashboard-content,
        .enrollment-page .dashboard-card,
        .enrollment-page .dashboard-card-body,
        .enrollment-page .table-responsive,
        .enrollment-page .fixed-table-container,
        .enrollment-page .fixed-table-body {
            overflow: visible !important;
            height: auto !important;
            max-height: none !important;
        }

        ::-webkit-scrollbar {
            display: none !important;
        }

        * {
            scrollbar-width: none !important;
        }

        #enrollmentsTable tr {
            break-inside: avoid;
        }
    }
</style>
@endsection

@section('content')
<div class="enrollment-page">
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
                {{-- Mensagem de sucesso vinda do controller (ex.: candidatura aceite/eliminada) --}}
                @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
                @endif

                <div class="dashboard-row">
                    {{-- Título da secção --}}
                    <div class="mb-4">
                        <h2 class="h5 fw-semibold text-gray-800 mb-0"></h2>
                    </div>

                    {{-- Garante que $enrollments existe, mesmo que o controller não o envie --}}
                    @php
                    $enrollments = $enrollments ?? collect();
                    @endphp

                    <div class="d-flex justify-content-end mb-3 no-print">
                        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus me-1" aria-hidden="true"></i>Nova Candidatura
                        </a>
                    </div>

                    <div class="dashboard-card">
                        {{-- Cabeçalho do cartão: título, total, pesquisa, imprimir e nova candidatura --}}
                        <div class="dashboard-card-header py-4 px-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                {{-- Título e total de candidaturas --}}
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="mb-0">Candidaturas submetidas</h5>

                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ $enrollments->count() }}
                                    </span>
                                </div>

                                {{-- Pesquisa, filtro e ações da lista --}}
                                <div class="enrollment-list-controls no-print">
                                    <div class="input-group enrollment-search">
                                        <span class="input-group-text"><i class="bi bi-search"
                                                aria-hidden="true"></i></span>
                                        <input type="search" id="enrollmentSearch" class="form-control"
                                            placeholder="Pesquisar candidaturas..." aria-label="Pesquisar candidaturas"
                                            @disabled($enrollments->isEmpty())>
                                    </div>
<<<<<<< HEAD
                                    <select id="courseFilter" class="form-select enrollment-course-filter"
                                        aria-label="Filtrar por curso" @disabled($enrollments->isEmpty())>
                                        <option value="">Todos os cursos</option>
                                        @foreach ($enrollments->pluck('course.courseName')->filter()->unique()->sort()
                                        as $courseName)
                                        <option value="{{ $courseName }}">{{ $courseName }}</option>
                                        @endforeach
                                    </select>
=======

                                    <select id="courseFilter" class="form-select enrollment-course-filter"
                                        aria-label="Filtrar por curso" @disabled($courses->isEmpty())>

                                        <option value="">Todos os cursos</option>

                                        @foreach ($courses as $course)
                                        <option value="{{ $course->courseName }}">
                                            {{ $course->courseName }}
                                        </option>
                                        @endforeach
                                    </select>

>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
                                    <button type="button" id="printEnrollments" class="btn btn-outline-primary"
                                        @disabled($enrollments->isEmpty())>
                                        <i class="bi bi-printer me-1" aria-hidden="true"></i>Imprimir
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Resumo que só aparece na impressão: curso filtrado e total de candidatos --}}
                        <p class="print-only px-4 pt-3 mb-0 fw-semibold" id="printSummary"></p>

                        <div class="dashboard-card-body p-0">
                            {{-- Estado vazio: quando não há candidaturas --}}
                            @if ($enrollments->isEmpty())
                            <div class="px-4 py-5 text-center">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                                    <p class="fw-semibold mb-1">Ainda não existem candidaturas.</p>
                                    <p class="small mb-0">
                                        As candidaturas submetidas aparecerão aqui.
                                    </p>
                                </div>
                            </div>
                            @else
                            {{-- Datatable de candidaturas (pesquisa e paginação) --}}
                            <table id="enrollmentsTable" class="table table-custom table-hover align-middle mb-0"
                                data-toggle="table" data-theme="bootstrap5" data-locale="pt-PT"
                                data-classes="table table-custom table-hover align-middle mb-0" data-pagination="true"
                                data-page-size="10" data-page-list="[10, 25, 50]" data-search="true"
                                data-search-selector="#enrollmentSearch">
                                {{-- Títulos das colunas --}}
                                <thead>
                                    <tr>
                                        <th scope="col" data-field="enrollmentCode">Código de inscrição</th>
                                        <th scope="col" data-field="fullName">Candidato</th>
                                        <th scope="col" data-field="phone">Telefone</th>
                                        <th scope="col" data-field="idCard">Numéro do Bilhete</th>
                                        <th scope="col" data-field="applicationDate">Data da candidatura</th>
                                        <th scope="col" data-field="status">Estado</th>
                                        {{-- Coluna oculta: serve só para filtrar (e imprimir) por curso --}}
                                        <th scope="col" data-field="courseName" data-visible="false"
                                            data-switchable="false">Curso</th>
                                        <th scope="col" data-field="actions" data-searchable="false"
                                            data-switchable="false" data-halign="center" data-align="center">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {{-- Uma linha por candidatura --}}
                                    @foreach ($enrollments as $enrollment)
                                    <tr>
                                        <td class="text-nowrap py-2">
                                            {{ $enrollment->enrollmentCode ?? '—' }}
                                        </td>
                                        {{-- Candidato: avatar redondo e pequeno + nome --}}
                                        <td class="text-nowrap py-2">
                                            <div class="d-flex align-items-center"> {{-- foi usado para ter o icone das
                                                inscrições --}}
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($enrollment->fullName ?? 'Candidato') }}&background=6366f1&color=fff"
                                                    alt="{{ $enrollment->fullName ?? 'Candidato' }}"
                                                    class="student-avatar rounded-circle me-2"
                                                    style="width: 32px; height: 32px; object-fit: cover;" loading="lazy"
                                                    decoding="async">

                                                <span class="student-name">{{ $enrollment->fullName ?? '—' }}</span>
                                            </div>
                                        </td>

                                        {{-- Telefone --}}
                                        <td class="text-nowrap py-2">
                                            {{ $enrollment->phone ?? '—' }}
                                        </td>

                                        {{-- Curso: nome obtido pela relação com Course --}}
                                        <td class="text-nowrap py-2">
                                            {{ $enrollment->idCard ? : ' — ' }}
                                        </td>

                                        {{-- Data: aceita objeto de data ou texto e formata como dd/mm/aaaa --}}
                                        <td class="text-nowrap py-2">
                                            {{ $enrollment->created_at
                                            ?
                                            \Carbon\Carbon::parse($enrollment->created_at)->format('d/m/Y H:i')
                                            : '—' }}
                                        </td>
                                        {{-- Estado da candidatura --}}
                                        <td class="text-nowrap py-2">
                                            {{ $enrollment->status ? : ' — ' }}
                                        </td>

                                        {{-- Curso (coluna oculta usada pelo filtro) --}}
                                        <td>{{ $enrollment->course->courseName ?? '' }}</td>

<<<<<<< HEAD
                                        {{-- Ações: Detalhes, Aceitar e Eliminar --}}
=======
                                        {{-- Ações: Detalhes, estado da candidatura e Eliminar --}}
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
                                        <td class="text-center text-nowrap py-2">
                                            {{-- Ver detalhes da candidatura --}}
                                            <a class="btn-action btn-view"
                                                href="{{ route('enrollments.show', $enrollment) }}" title="Detalhes"
                                                aria-label="Detalhes">
                                                <i aria-hidden="true" class="bi bi-eye"></i>
                                            </a>

<<<<<<< HEAD
=======
                                            @if ($enrollment->status === 'pedente')
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
                                            {{-- Aceitar candidatura (POST protegido com CSRF) --}}
                                            <form class="d-inline"
                                                action="{{ route('enrollments.accept', $enrollment) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-action btn-accept" title="Aceitar"
                                                    aria-label="Aceitar">
                                                    <i aria-hidden="true" class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
<<<<<<< HEAD
=======
                                            @elseif ($enrollment->status === 'aceite')
                                            <a class="btn btn-sm btn-success"
                                                href="{{ route('registrations.create', ['enrollment' => $enrollment->id]) }}">
                                                Matricular
                                            </a>
                                            @endif
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)

                                            {{-- Eliminar candidatura (DELETE com confirmação) --}}
                                            <form class="d-inline"
                                                action="{{ route('enrollments.destroy', $enrollment) }}" method="POST"
                                                onsubmit="return confirm('Tem a certeza de que pretende eliminar esta candidatura?');">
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

        {{-- Rodapé --}}
        @include('layouts.footer')
    </div>
</div>

{{-- Scripts da datatable (jQuery + Bootstrap Table + tradução pt-PT) --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/locale/bootstrap-table-pt-PT.min.js"></script>

{{-- Filtro por curso e botão Imprimir: imprime só os candidatos que estão filtrados --}}
<script>
    const printButton = document.getElementById('printEnrollments');

    const table = $('#enrollmentsTable');
    const courseFilter = document.getElementById('courseFilter');
    const printSummary = document.getElementById('printSummary');

    if (courseFilter) {
        courseFilter.addEventListener('change', function () {
            const course = this.value;
            table.bootstrapTable('filterBy', course ? { courseName: course } : {});
        });
    }

    // Escreve na linha de resumo da impressão o curso filtrado e o total de candidatos
    function updatePrintSummary() {
        if (!printSummary) { return; }

        const course = courseFilter && courseFilter.value ? courseFilter.value : 'Todos os cursos';
        const total = table.bootstrapTable('getData').length;

        printSummary.textContent = 'Curso: ' + course + ' — ' + total + ' candidato(s)';
    }

    if (printButton) {

        // Antes de imprimir mostra todas as linhas filtradas (sem paginação); depois volta ao normal
        window.addEventListener('beforeprint', function () {
            updatePrintSummary();
            table.bootstrapTable('togglePagination');
        });
        window.addEventListener('afterprint', function () { table.bootstrapTable('togglePagination'); });

        printButton.addEventListener('click', function () { window.print(); });
    }
</script>
@endsection