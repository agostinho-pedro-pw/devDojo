@extends('layouts._admin.main')

@section('title', 'Pauta virtual - SGSchool')
@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }

            .sidebar,
            .sidebar-overlay,
            .top-navbar,
            .dashboard-footer,
            .no-print {
                display: none !important;
            }

            .main-wrapper {
                margin-left: 0 !important;
            }

            .dashboard-content {
                padding: 0 !important;
            }

            .dashboard-card {
                border: 0 !important;
                box-shadow: none !important;
            }

            .grade-sheet-table {
                font-size: 9px;
            }
        }
    </style>
@endsection

@section('content')
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Pauta virtual</h1>
                    <p class="text-muted mb-0">Consulte as notas e os resultados dos alunos.</p>
                </div>

                <div class="dashboard-card mb-3 no-print">
                    <div class="dashboard-card-body">
                        <form action="{{ route('gradeSheet.index') }}" method="GET" class="row g-3 align-items-end" id="gradeSheetFilters">
                            <div class="col-12 col-sm-6 col-xl-3">
                                <label for="academic_year_id" class="form-label">Ano lectivo</label>
                                <select name="academic_year_id" id="academic_year_id" class="form-select" onchange="this.form.submit()">
                                    @foreach ($academicYears as $academicYearOption)
                                        <option value="{{ $academicYearOption->id }}"
                                            @selected($academicYearId === (string) $academicYearOption->id)>
                                            {{ $academicYearOption->designation }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-3">
                                <label for="school_class_id" class="form-label">Turma</label>
                                <select name="school_class_id" id="school_class_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">Todas as turmas</option>
                                    @foreach ($schoolClassOptions as $schoolClassOption)
                                        <option value="{{ $schoolClassOption['id'] }}"
                                            data-academic-year-id="{{ $schoolClassOption['academicYearId'] }}"
                                            @selected($schoolClassId === $schoolClassOption['id'])>
                                            {{ $schoolClassOption['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-3">
                                <label for="period" class="form-label">Período</label>
                                <select name="period" id="period" class="form-select" onchange="this.form.submit()">
                                    @foreach (['1' => '1.º trimestre', '2' => '2.º trimestre', '3' => '3.º trimestre', 'final' => 'Pauta final'] as $periodValue => $periodName)
                                        <option value="{{ $periodValue }}" @selected($period === $periodValue)>
                                            {{ $periodName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-3">
                                <label for="gradeSheetSearch" class="form-label">Pesquisa</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                    <input type="search" id="gradeSheetSearch" name="search" class="form-control"
                                        value="{{ $search }}" placeholder="Nome ou N.º estudante (AL-XXX26)">
                                </div>
                            </div>
                        </form>
                        @if ($search !== '' || $schoolClassId !== '' || $period !== 'final')
                            <div class="px-0 pt-3">
                                <a href="{{ route('gradeSheet.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1" aria-hidden="true"></i>Listar
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($academicYearId !== '' && $schoolClasses->isEmpty())
                    <div class="alert alert-info" role="status">
                        Não existem turmas para o ano lectivo seleccionado.
                    </div>
                @endif

                @if ($academicYear)
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                        <div>
                            <h2 class="h5 mb-1">{{ $schoolName }}</h2>
                            @if ($selectedSchoolClass)
                                <div>{{ $academicYear->designation }} — {{ $selectedSchoolClass->course->courseName }}</div>
                                <div>
                                    {{ $selectedSchoolClass->classLevel?->classLevelName }}
                                    {{ $selectedSchoolClass->className }} — {{ $periodLabel }}
                                </div>
                            @else
                                <div>{{ $academicYear->designation }} — {{ $periodLabel }}</div>
                            @endif
                        </div>
                        <div class="d-flex gap-2 no-print">
                            <a class="btn btn-primary"
                                href="{{ route('gradeSheet.pdf', [
                                    'academic_year_id' => $academicYearId,
                                    'school_class_id' => $schoolClassId,
                                    'period' => $period,
                                    'search' => $search,
                                ]) }}">
                                Descarregar PDF
                            </a>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <div class="table-responsive">
                            @if ($selectedSchoolClass)
                                @include('admin.gradeSheet._table', ['rows' => $paginatedRows])
                            @else
                                <table class="table table-striped table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">N.º estudante</th>
                                            <th scope="col">Nome</th>
                                            <th scope="col">Turma</th>
                                            <th scope="col" class="text-center">Média</th>
                                            <th scope="col" class="text-center">Resultado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($paginatedRows as $summaryRow)
                                            <tr>
                                                <td>{{ $summaryRow['registration']->studentId }}</td>
                                                <td>{{ $summaryRow['registration']->fullName }}</td>
                                                <td>{{ $summaryRow['schoolClass']->className }}</td>
                                                <td class="text-center {{ $summaryRow['average'] < 10 ? 'text-danger' : '' }}">
                                                    {{ number_format($summaryRow['average'], 2, ',', '.') }}
                                                </td>
                                                <td class="text-center">{{ $resultLabels[$summaryRow['result']] ?? $resultLabels['incompleto'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    Não existem alunos para esta pauta.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            @endif
                        </div>
                        @if ($paginatedRows)
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 px-4 py-3 no-print">
                                <p class="text-muted mb-0 text-start">
                                    Mostrando {{ $paginatedRows->lastItem() ?? 0 }} de {{ $paginatedRows->total() }}
                                </p>
                                <nav aria-label="Paginação">
                                    <ul class="pagination mb-0">
                                        <li class="page-item {{ $paginatedRows->onFirstPage() ? 'disabled' : '' }}">
                                            @if ($paginatedRows->onFirstPage())
                                                <span class="page-link" aria-disabled="true">Anterior</span>
                                            @else
                                                <a class="page-link" href="{{ $paginatedRows->previousPageUrl() }}">Anterior</a>
                                            @endif
                                        </li>
                                        <li class="page-item {{ $paginatedRows->hasMorePages() ? '' : 'disabled' }}">
                                            @if ($paginatedRows->hasMorePages())
                                                <a class="page-link" href="{{ $paginatedRows->nextPageUrl() }}">Seguinte</a>
                                            @else
                                                <span class="page-link" aria-disabled="true">Seguinte</span>
                                            @endif
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        @endif
                    </div>

                    @if ($period === 'final')
                        <div class="d-flex flex-wrap gap-4 mt-3">
                            @foreach ($resultLabels as $result => $label)
                                <strong>
                                    @if ($result === 'incompleto')
                                        Total de alunos em curso: {{ $summary[$result] }}
                                    @else
                                        Total de {{ strtolower($label) }}s: {{ $summary[$result] }}
                                    @endif
                                </strong>
                            @endforeach
                        </div>
                    @endif

                    <div class="d-none d-print-flex justify-content-around mt-5">
                        <div class="text-center">O(a) Director(a)<br><br>________________________</div>
                        <div class="text-center">O(a) Director(a) de Turma<br><br>________________________</div>
                    </div>
                @endif
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
    <script>
        const academicYearSelect = document.getElementById('academic_year_id');
        const schoolClassSelect = document.getElementById('school_class_id');

        function updateSchoolClasses() {
            for (const option of schoolClassSelect.options) {
                if (option.value === '') {
                    continue;
                }

                const matchesYear = option.dataset.academicYearId === academicYearSelect.value;
                option.hidden = !matchesYear;
                option.disabled = !matchesYear;
            }
        }

        academicYearSelect.addEventListener('change', () => {
            schoolClassSelect.value = '';
            updateSchoolClasses();
        });

        updateSchoolClasses();
    </script>
    @include('pdf.search-link-script')
@endsection
