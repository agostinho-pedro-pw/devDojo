@extends('layouts._admin.main')

@section('title', 'Candidaturas de Matrícula')

@section('language', 'pt-PT')

@section('head')

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.css">

<style>
    .enrollment-page .dashboard-content {
        padding: 24px;
    }

    /* Campos do contentor de filtros */
    .enrollment-page .enrollment-filters .form-control,
    .enrollment-page .enrollment-filters .form-select,
    .enrollment-page .enrollment-filters .input-group-text {
        height: 40px;
        font-size: 14px;
        border-radius: 8px;
    }

    .enrollment-page .enrollment-filters .form-select {
        text-overflow: ellipsis;
    }

    /* Une o ícone ao campo de pesquisa */
    .enrollment-page .enrollment-filters .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .enrollment-page .enrollment-filters .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

    /* Espaço nas laterais da tabela */
    .enrollment-page #enrollmentsTable th:first-child,
    .enrollment-page #enrollmentsTable td:first-child {
        padding-left: 24px;
    }

    /* Estado */
    .enrollment-page .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 68px;
        padding: 2px 8px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
    }

    .enrollment-page .status-badge.pendente {
        background: #f5a623;
        color: #fff;
    }

    .enrollment-page .status-badge.aceite {
        background: #28b779;
        color: #fff;
    }

    .enrollment-page .status-badge.pago {
        background: #28b779;
        color: #fff;
    }

    .enrollment-page .status-badge.neutro {
        color: #6c757d;
    }

    .linha-clicavel {
        cursor: pointer;
    }

    .linha-clicavel:hover {
        background-color: #f4f5ff;
    }

    /* Menu de ações */
    .enrollment-page .dropdown-menu {
        padding: 0;
        overflow: hidden;
        border-radius: 8px;
    }

    .enrollment-page .dropdown-menu .dropdown-item {
        display: flex;
        align-items: center;
        width: 100%;
        margin: 0;
        padding: 0.6rem 1rem;
        border-radius: 0;
    }

    .enrollment-page .dropdown-menu .dropdown-item i {
        color: inherit;
    }

    .enrollment-page .dropdown-menu .dropdown-divider {
        margin: 0;
    }

    .enrollment-page .dropdown-menu .item-view:hover {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd !important;
    }

    .enrollment-page .dropdown-menu .item-edit:hover {
        background-color: rgba(253, 126, 20, 0.1);
        color: #d9650a !important;
    }

    .enrollment-page .dropdown-menu .item-accept:hover {
        background-color: rgba(25, 135, 84, 0.1);
        color: #198754 !important;
    }

    .enrollment-page .dropdown-menu .item-delete:hover {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545 !important;
    }

    .enrollment-page .print-only {
        display: none;
    }

    @media (max-width: 767.98px) {
        .enrollment-page .dashboard-content {
            padding: 16px;
        }

        /* No telemóvel a pesquisa deixa de ocupar 2 colunas */
        .enrollment-page .enrollment-filters>div[style*="span 2"] {
            grid-column: auto !important;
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
        #enrollmentsTable th:last-child,
        #enrollmentsTable td:last-child {
            display: none !important;
        }

        .main-wrapper {
            margin-left: 0 !important;
        }

        .enrollment-page .dashboard-content {
            padding: 0;
        }

        .enrollment-page .dashboard-card {
            border: 0;
            box-shadow: none;
        }

        .enrollment-page .print-only {
            display: block;
        }

        .enrollment-page .fixed-table-container,
        .enrollment-page .fixed-table-body {
            overflow: visible !important;
            height: auto !important;
        }

        /* Mantém as cores do estado no papel */
        .enrollment-page .status-badge {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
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
    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        {{-- Cabeçalho superior: botão do menu --}}
        @include('layouts._admin.header')

        {{-- Conteúdo principal --}}
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                {{-- Mensagem de sucesso vinda do controller (ex.: candidatura aceite/eliminada) --}}
                @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
                @endif

                {{-- Garante que $enrollments existe, mesmo que o controller não o envie --}}
                @php
                $enrollments = $enrollments ?? collect();
                @endphp

                <div class="dashboard-row">
                    {{-- 1) Título e total à esquerda, botões à direita (sem cartão) --}}
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h1 class="h3 fw-bold mb-0">Candidaturas submetidas</h1>

                                <span class="badge bg-primary-subtle text-primary">
                                    {{ $enrollments->isEmpty() ? 0 : $enrollments->total() }}
                                </span>
                            </div>
                            <p class="text-muted mb-0">Gerir as candidaturas de matrícula</p>
                        </div>

                        <div class="d-flex flex-wrap gap-2 no-print">
                            <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Nova Candidatura
                            </a>
                            <button type="button" id="printEnrollments" class="btn btn-outline-secondary"
                                @disabled($enrollments->isEmpty())>
                                <i class="bi bi-printer me-2" aria-hidden="true"></i>Imprimir
                            </button>
                        </div>
                    </div>

                    {{-- 2) Contentor dos filtros (separado): curso, estado e pesquisa --}}
                    <div class="dashboard-card mb-3 no-print">
                        <div class="dashboard-grid grid-cols-4 mb-3 enrollment-filters">
                            <div>
                                <label for="courseFilter" class="form-label small">Curso</label>
                                <select id="courseFilter" class="form-select" aria-label="Filtrar por curso"
                                    @disabled($enrollments->isEmpty())>
                                    <option value="">Todos os cursos</option>
                                    @foreach ($enrollments->pluck('course.courseName')->filter()->unique()->sort()
                                    as $courseName)
                                    <option value="{{ $courseName }}">{{ $courseName }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="statusFilter" class="form-label small">Estado</label>
                                <form method="GET" action="{{ url()->current() }}" class="m-0">
                                    <select id="statusFilter" name="status" class="form-select"
                                        aria-label="Filtrar por estado" onchange="this.form.submit()">
                                        @foreach ($statusOptions as $value => $label)
                                        <option value="{{ $value }}" @selected($status===$value)>
                                            {{ $label }}
                                        </option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>

                            {{-- A pesquisa ocupa 2 colunas para fechar a linha --}}
                            <div style="grid-column: span 2;">
                                <label for="enrollmentSearch" class="form-label small">Pesquisa</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"
                                            aria-hidden="true"></i></span>
                                    <input type="search" id="enrollmentSearch" class="form-control"
                                        placeholder="Pesquisar candidaturas..." aria-label="Pesquisar candidaturas"
                                        @disabled($enrollments->isEmpty())>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3) Contentor da tabela (só a tabela) --}}
                    <div class="dashboard-card">
                        {{-- Resumo que só aparece na impressão: curso filtrado e total de candidatos --}}
                        <p class="print-only px-4 pt-3 mb-0 fw-semibold" id="printSummary"></p>

                        <div class="dashboard-card-body p-0">
                            {{-- Estado vazio: quando não há candidaturas --}}
                            @if ($enrollments->isEmpty())
                            <div class="px-4 py-5 text-center">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                                    <p class="fw-semibold mb-1">Não existem candidaturas neste estado.</p>
                                    <p class="small mb-0">
                                        As candidaturas submetidas aparecerão aqui.
                                    </p>
                                </div>
                            </div>
                            @else
                            {{-- Datatable de candidaturas (pesquisa e paginação) --}}
                            <br>
                            <table id="enrollmentsTable" class="table table-custom table-hover align-middle mb-0"
                                data-toggle="table" data-theme="bootstrap5" data-locale="pt-PT"
                                data-classes="table table-custom table-hover align-middle mb-0" data-search="true"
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
                                        <th scope="col" data-field="payment">Pagamento</th>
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
                                    <tr class="linha-clicavel"
                                        data-href="{{ route('enrollments.show', $enrollment->id) }}">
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
                                            @php
                                            $statusBadgeClass = match (strtolower((string) $enrollment->status)) {
                                            'pendente', 'pedente' => 'pendente',
                                            'aceite' => 'aceite',
                                            default => 'neutro',
                                            };
                                            $statusLabel = match (strtolower((string) $enrollment->status)) {
                                            'pendente', 'pedente' => 'pendente',
                                            'aceite' => 'aceite',
                                            default => $enrollment->status,
                                            };
                                            @endphp
                                            <span class="status-badge {{ $statusBadgeClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        {{-- Estado do pagamento --}}
                                        <td class="text-nowrap py-2">
                                            @php
                                            $paymentStatus = $enrollment->payment?->status ?? 'pendente';
                                            @endphp
                                            <span class="status-badge {{ $paymentStatus === 'pago' ? 'pago' : 'pendente' }}">
                                                {{ $paymentStatus === 'pago' ? 'Pago' : 'Pendente' }}
                                            </span>
                                        </td>

                                        {{-- Curso (coluna oculta usada pelo filtro) --}}
                                        <td>{{ $enrollment->course->courseName ?? '' }}</td>

                                        {{-- Ações: menu suspenso --}}
                                        <td class="text-center text-nowrap py-2">
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-light"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false"
                                                    aria-label="Ações">
                                                    <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                                </button>

                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item item-view"
                                                            href="{{ route('enrollments.show', $enrollment) }}">
                                                            <i class="bi bi-eye me-2"></i> Ver
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item item-edit"
                                                            href="{{ Route::has('enrollments.edit') ? route('enrollments.edit', $enrollment) : '#' }}">
                                                            <i class="bi bi-pencil me-2"></i> Editar
                                                        </a>
                                                    </li>
                                                    @if (in_array($enrollment->status,
                                                    \App\Models\Enrollment::PENDING_STATUSES, true)
                                                    && $enrollment->payment?->status === 'pago')
                                                    <li>
                                                        <form action="{{ route('enrollments.accept', $enrollment) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit"
                                                                class="dropdown-item item-accept text-success">
                                                                <i class="bi bi-check-circle me-2"
                                                                    aria-hidden="true"></i>
                                                                Aceitar
                                                            </button>
                                                        </form>
                                                    </li>
                                                    @endif
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('enrollments.destroy', $enrollment) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Tem a certeza de que pretende eliminar esta candidatura?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="dropdown-item item-delete text-danger">
                                                                <i class="bi bi-trash me-2"></i> Eliminar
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

                            {{-- Paginação (só aparece com mais de 7 candidaturas) --}}
                            @if ($enrollments->hasPages())
                            <div class="px-4 py-3 no-print">
                                <ul class="pagination justify-content-end mb-0">
                                    <li class="page-item {{ $enrollments->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $enrollments->previousPageUrl() }}">Anterior</a>
                                    </li>
                                    <li class="page-item {{ $enrollments->hasMorePages() ? '' : 'disabled' }}">
                                        <a class="page-link" href="{{ $enrollments->nextPageUrl() }}">Seguinte</a>
                                    </li>
                                </ul>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- Rodapé --}}
        @include('layouts._admin.footer')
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
    const enrollmentsTableBody = document.querySelector('#enrollmentsTable tbody');

    if (enrollmentsTableBody) {
        // Reaplica o destino quando a pesquisa ou paginação recria as linhas.
        table.on('post-body.bs.table', function () {
            enrollmentsTableBody.querySelectorAll('tr').forEach(function (linha) {
                const detailsLink = linha.querySelector('td:last-child a');
                if (detailsLink) {
                    linha.classList.add('linha-clicavel');
                    linha.dataset.href = detailsLink.href;
                }
            });
        });

        enrollmentsTableBody.addEventListener('click', function (e) {
            const linha = e.target.closest('tr.linha-clicavel');
            if (!linha || !enrollmentsTableBody.contains(linha)) { return; }
            if (e.target.closest('.btn-action, .dropdown, .dropdown-menu, a, button, form, td:last-child')) { return; }
            window.location.href = linha.dataset.href;
        });
    }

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

        window.addEventListener('beforeprint', updatePrintSummary);

        printButton.addEventListener('click', function () { window.print(); });
    }
</script>
@endsection