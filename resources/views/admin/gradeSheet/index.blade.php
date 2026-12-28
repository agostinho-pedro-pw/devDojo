@extends('layouts._admin.main')

@section('title', 'Pauta virtual - sgSchool')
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
                    <p class="text-muted mb-0">Consulte as notas e os resultados da turma.</p>
                </div>

                <div class="dashboard-card mb-3 no-print">
                    <div class="dashboard-card-body">
                        <form action="{{ route('gradeSheet.index') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-lg-2">
                                <label for="academic_year_id" class="form-label">Ano letivo</label>
                                <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                                    <option value="">Selecione um ano letivo...</option>
                                    @foreach ($academicYears as $academicYearOption)
                                        <option value="{{ $academicYearOption->id }}"
                                            @selected($academicYearId === (string) $academicYearOption->id)>
                                            {{ $academicYearOption->designation }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <label for="course_id" class="form-label">Curso</label>
                                <select name="course_id" id="course_id" class="form-select">
                                    <option value="">Todos os cursos...</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" @selected($courseId === (string) $course->id)>
                                            {{ $course->courseName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <label for="class_level_id" class="form-label">Classe</label>
                                <select name="class_level_id" id="class_level_id" class="form-select">
                                    <option value="">Todas as classes...</option>
                                    @foreach ($classLevels as $classLevel)
                                        <option value="{{ $classLevel->classLevelId }}"
                                            @selected($classLevelId === (string) $classLevel->classLevelId)>
                                            {{ $classLevel->classLevelName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <label for="school_class_id" class="form-label">Turma</label>
                                <select name="school_class_id" id="school_class_id" class="form-select" required>
                                    <option value="">Selecione uma turma...</option>
                                    @foreach ($schoolClasses as $schoolClassOption)
                                        <option value="{{ $schoolClassOption->id }}"
                                            @selected($schoolClassId === (string) $schoolClassOption->id)>
                                            {{ $schoolClassOption->classLevel?->classLevelName }}
                                            {{ $schoolClassOption->className }} — {{ $schoolClassOption->course->courseName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <label for="period" class="form-label">Período</label>
                                <select name="period" id="period" class="form-select" required>
                                    <option value="">Selecione...</option>
                                    @foreach (['1' => '1.º trimestre', '2' => '2.º trimestre', '3' => '3.º trimestre', 'final' => 'Pauta final'] as $periodValue => $periodName)
                                        <option value="{{ $periodValue }}" @selected($period === $periodValue)>
                                            {{ $periodName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <button type="submit" class="btn btn-primary w-100">Pesquisar</button>
                            </div>
                        </form>
                    </div>
                </div>

                @if ($academicYearId !== '' && $schoolClasses->isEmpty())
                    <div class="alert alert-info" role="status">
                        Não existem turmas para o ano lectivo e os filtros seleccionados.
                    </div>
                @endif

                @if ($selectedSchoolClass && $academicYear && $period !== '')
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                        <div>
                            <h2 class="h5 mb-1">{{ $schoolName }}</h2>
                            <div>{{ $academicYear->designation }} — {{ $selectedSchoolClass->course->courseName }}</div>
                            <div>
                                {{ $selectedSchoolClass->classLevel?->classLevelName }}
                                {{ $selectedSchoolClass->className }} — {{ $periodLabel }}
                            </div>
                        </div>
                        <div class="d-flex gap-2 no-print">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                                Imprimir
                            </button>
                            <a class="btn btn-primary"
                                href="{{ route('gradeSheet.pdf', [
                                    'academic_year_id' => $academicYearId,
                                    'school_class_id' => $schoolClassId,
                                    'period' => $period,
                                ]) }}">
                                Descarregar PDF
                            </a>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <div class="table-responsive">
                            @include('admin.gradeSheet._table')
                        </div>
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
@endsection
