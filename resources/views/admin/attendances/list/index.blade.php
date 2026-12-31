@extends('layouts._admin.main')

@section('title', 'Assiduidade - SGSchool')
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

                @if ($selectedAssignment)
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <h1 class="h3 fw-bold mb-1">
                                {{ $selectedAssignment->schoolClass->classLevel?->classLevelName }}
                                {{ $selectedAssignment->schoolClass->className }} —
                                {{ $selectedAssignment->subject->name }}
                            </h1>
                            <p class="text-muted mb-0">Marcar a assiduidade dos alunos desta turma.</p>
                        </div>
                        <a href="{{ route('attendances.index', ['search' => $search]) }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Voltar
                        </a>
                    </div>

                    <div class="dashboard-card mb-3" id="attendance-filter">
                        <div class="dashboard-card-body">
                            <form action="{{ route('attendances.index') }}" method="GET"
                                class="row g-3 align-items-end">
                                <input type="hidden" name="teaching_assignment_id"
                                    value="{{ $selectedAssignment->id }}">
                                <input type="hidden" name="search" value="{{ $search }}">
                                <div class="col-sm-8 col-md-6 col-lg-4">
                                    <label for="date" class="form-label">Data</label>
                                    <input type="date" name="date" id="date" class="form-control"
                                        value="{{ $date }}" required onchange="this.form.submit()">
                                </div>
                                <div class="col-sm-4 col-md-3 col-lg-2">
                                    <button type="submit" class="btn btn-outline-primary w-100">Carregar</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="dashboard-card" id="attendance-form">
                        <div class="dashboard-card-body border-bottom">
                            <h2 class="h5 mb-0">
                                Assiduidade de {{ $selectedAssignment->schoolClass->className }} —
                                {{ $selectedAssignment->subject->name }}
                                <span class="text-muted fw-normal">({{ \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') }})</span>
                            </h2>
                        </div>
                        <form action="{{ route('attendances.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="teaching_assignment_id" value="{{ $selectedAssignment->id }}">
                            <input type="hidden" name="date" value="{{ $date }}">

                            <div class="table-responsive admin-entity-list-container">
                                <table class="table table-hover align-middle mb-0 {{ auth()->user()->role === 'admin' ? 'table-striped admin-table' : '' }}">
                                    <thead>
                                        <tr>
                                            <th scope="col">N.º estudante</th>
                                            <th scope="col">Nome</th>
                                            <th scope="col" class="text-center">Total de faltas</th>
                                            <th scope="col" class="text-center">Não justificadas</th>
                                            <th scope="col" class="text-center">Faltou</th>
                                            <th scope="col" class="text-center">Justificada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($registrations as $registration)
                                            @php
                                                $attendance = $attendanceByRegistration->get($registration->id);
                                                $totals = $totalsByRegistration->get($registration->id);
                                                $oldAbsentIds = old(
                                                    'absent_registration_ids',
                                                    $attendanceByRegistration->keys()->all()
                                                );
                                                $oldAbsentIds = array_map('strval', $oldAbsentIds);
                                            @endphp
                                            <tr>
                                                <td>{{ $registration->studentId }}</td>
                                                <td>{{ $registration->fullName }}</td>
                                                <td class="text-center">{{ $totals->total_absences ?? 0 }}</td>
                                                <td class="text-center">{{ $totals->unexcused_absences ?? 0 }}</td>
                                                <td class="text-center">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="absent_registration_ids[]"
                                                        value="{{ $registration->id }}"
                                                        aria-label="Marcar falta de {{ $registration->fullName }}"
                                                        @checked(in_array((string) $registration->id, $oldAbsentIds, true))>
                                                </td>
                                                <td class="text-center">
                                                    <input type="hidden"
                                                        name="justified[{{ $registration->id }}]" value="0">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="justified[{{ $registration->id }}]" value="1"
                                                        aria-label="Justificar falta de {{ $registration->fullName }}"
                                                        @checked((bool) old(
                                                            'justified.'.$registration->id,
                                                            $attendance?->justified ?? false
                                                        ))>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    Sem alunos nesta turma
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($registrations->isNotEmpty())
                                <div class="dashboard-card-body text-end">
                                    <button type="submit" class="btn btn-primary">Guardar assiduidade</button>
                                </div>
                            @endif
                        </form>
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <h1 class="h3 fw-bold mb-1">Assiduidade</h1>
                            <p class="text-muted mb-0">Escolha uma atribuição para consultar ou marcar a assiduidade.</p>
                        </div>
                    </div>

                    <div class="dashboard-card mb-3" id="attendance-filter">
                        <div class="dashboard-card-body">
                            <form action="{{ route('attendances.index') }}" method="GET"
                                class="row g-3 align-items-end">
                                <div class="col-md-8 col-lg-9">
                                    <label for="attendanceSearch" class="form-label">Pesquisar por turma, disciplina ou curso</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-search" aria-hidden="true"></i>
                                        </span>
                                        <input type="search" id="attendanceSearch" name="search" class="form-control"
                                            value="{{ $search }}" placeholder="Pesquisar atribuições..."
                                            aria-label="Pesquisar por turma, disciplina ou curso"
                                            @disabled($assignments->isEmpty())>
                                    </div>
                                </div>
                                <div class="col-md-4 col-lg-3">
                                    <label for="date" class="form-label">Data</label>
                                    <input type="date" name="date" id="date" class="form-control"
                                        value="{{ $date }}" required onchange="this.form.submit()">
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="dashboard-card admin-entity-list-container">
                        <div class="table-responsive">
                            <table class="table table-custom table-hover align-middle mb-0 {{ auth()->user()->role === 'admin' ? 'table-striped admin-table' : '' }}"
                                id="attendanceAssignmentTable" data-admin-client-pagination
                                data-search-input="#attendanceSearch" data-pagination-empty="#noResultsRow">
                                <thead>
                                    <tr>
                                        <th scope="col">Turma</th>
                                        <th scope="col">Disciplina</th>
                                        <th scope="col">Curso</th>
                                        <th scope="col">Professor</th>
                                        <th scope="col">Turno</th>
                                        <th scope="col" class="text-center">Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($assignments as $assignment)
                                        @php
                                            $assignmentUrl = route('attendances.index', [
                                                'teaching_assignment_id' => $assignment->id,
                                                'date' => $date,
                                                'search' => $search,
                                            ]);
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $assignment->schoolClass->classLevel?->classLevelName }}
                                                {{ $assignment->schoolClass->className }}
                                            </td>
                                            <td>{{ $assignment->subject->name }}</td>
                                            <td>{{ $assignment->schoolClass->course?->courseName ?? '—' }}</td>
                                            <td>{{ $assignment->professor->fullName }}</td>
                                            <td>{{ ucfirst($assignment->schoolClass->period) }}</td>
                                            <td class="text-center text-nowrap">
                                                <a href="{{ $assignmentUrl }}" class="btn btn-sm btn-outline-primary">
                                                    Marcar assiduidade
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                Nenhuma atribuição encontrada.
                                            </td>
                                        </tr>
                                    @endforelse
                                    <tr id="noResultsRow" hidden>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Nenhuma atribuição corresponde à pesquisa.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
