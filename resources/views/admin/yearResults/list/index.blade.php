@extends('layouts._admin.main')

@section('title', 'Fim do ano lectivo - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
@endsection

@section('content')
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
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
                    <h1 class="h3 fw-bold mb-1">Fim do ano lectivo</h1>
                    <p class="text-muted mb-0">
                        Aprovação exige média mínima de 10 em cada disciplina e até
                        {{ \App\Models\Attendance::ABSENCE_LIMIT }} faltas não justificadas.
                    </p>
                </div>

                <div class="dashboard-card mb-3">
                    <div class="dashboard-card-body">
                        <form action="{{ route('yearResults.index') }}" method="GET"
                            class="row g-3 align-items-end">
                            <div class="col-lg-5">
                                <label for="academic_year_id" class="form-label">Ano lectivo</label>
                                <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                                    <option value="">Selecione um ano lectivo...</option>
                                    @foreach ($academicYears as $academicYear)
                                        <option value="{{ $academicYear->id }}"
                                            @selected($academicYearId === (string) $academicYear->id)>
                                            {{ $academicYear->designation }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-5">
                                <label for="school_class_id" class="form-label">Turma</label>
                                <select name="school_class_id" id="school_class_id" class="form-select"
                                    @disabled($academicYearId === '') required>
                                    <option value="">Selecione uma turma...</option>
                                    @foreach ($schoolClasses as $schoolClass)
                                        <option value="{{ $schoolClass->id }}"
                                            @selected($schoolClassId === (string) $schoolClass->id)>
                                            {{ $schoolClass->classLevel?->classLevelName }}
                                            {{ $schoolClass->className }} — {{ $schoolClass->course->courseName }}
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

                @if ($selectedSchoolClass && $academicYearId !== '')
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                        <h2 class="h5 mb-0">
                            {{ $selectedSchoolClass->classLevel?->classLevelName }}
                            {{ $selectedSchoolClass->className }}
                        </h2>
                        <form action="{{ route('yearResults.calculate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="academic_year_id" value="{{ $academicYearId }}">
                            <input type="hidden" name="school_class_id" value="{{ $schoolClassId }}">
                            <button type="submit" class="btn btn-outline-primary"
                                @disabled($hasConfirmedResults)>
                                Calcular resultados
                            </button>
                        </form>
                    </div>
                @endif

                <div class="dashboard-card admin-entity-list-container">
                    <div class="table-responsive">
                        <table class="table admin-table table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">N.º estudante</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Médias e faltas por disciplina</th>
                                    <th scope="col">Resultado</th>
                                    <th scope="col" class="text-center">Matrícula seguinte</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($yearResults as $yearResult)
                                    @php($calculation = $calculationsByRegistration->get($yearResult->registration_id))
                                    <tr>
                                        <td>{{ $yearResult->registration?->studentId ?? '—' }}</td>
                                        <td>{{ $yearResult->registration?->fullName ?? 'Aluno removido' }}</td>
                                        <td>
                                            @if ($calculation)
                                                <ul class="list-unstyled mb-0">
                                                    @foreach ($calculation['subjects'] as $subjectResult)
                                                        <li class="mb-2">
                                                            <strong>{{ $subjectResult['subject']->name }}:</strong>
                                                            @foreach ($subjectResult['trimester_averages'] as $trimester => $average)
                                                                T{{ $trimester }}
                                                                {{ $average === null ? 'NNL' : number_format($average, 2, ',', '.') }}
                                                                @if (! $loop->last)
                                                                    ·
                                                                @endif
                                                            @endforeach
                                                            <span class="fw-semibold">
                                                                — Final:
                                                                {{ $subjectResult['final_average'] === null
                                                                    ? 'NNL'
                                                                    : number_format($subjectResult['final_average'], 2, ',', '.') }}
                                                            </span>
                                                            <span class="text-muted d-block small">
                                                                Faltas: {{ $subjectResult['total_absences'] }}
                                                                ({{ $subjectResult['unexcused_absences'] }} não justificadas)
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-muted">Sem dados calculados.</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($yearResult->result === 'aprovado')
                                                <span class="badge bg-success">Aprovado</span>
                                            @elseif ($yearResult->result === 'reprovado')
                                                <span class="badge bg-danger">Reprovado</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Incompleto</span>
                                            @endif
                                            @if ($yearResult->confirmed_at)
                                                <span class="badge bg-secondary d-block mt-1">Confirmada</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if (! $yearResult->confirmed_at && $yearResult->result !== 'incompleto')
                                                <x-admin.action-menu>
                                                    <li>
                                                        <form
                                                            action="{{ route('yearResults.confirmEnrollment', $yearResult) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item item-accept">
                                                                <i class="bi bi-check-circle me-2"
                                                                    aria-hidden="true"></i>
                                                                @if (
                                                                    $yearResult->result === 'aprovado'
                                                                    && (int) $yearResult->schoolClass->class_level_id === $lastClassLevelId
                                                                )
                                                                    Concluir curso
                                                                @else
                                                                    Confirmar matrícula
                                                                @endif
                                                            </button>
                                                        </form>
                                                    </li>
                                                </x-admin.action-menu>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            @if ($selectedSchoolClass)
                                                Ainda não existem resultados calculados para esta turma.
                                            @else
                                                Seleccione o ano lectivo e a turma.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{ $yearResults->links('admin.partials.pagination') }}
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
