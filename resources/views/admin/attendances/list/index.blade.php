@extends('layouts._admin.main')

@section('title', 'Faltas - sgSchool')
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

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Faltas</h1>
                        <p class="text-muted mb-0">Escolha a atribuição e a data para marcar os alunos ausentes.</p>
                    </div>
                    <a href="{{ $selectedAssignment && $date !== '' ? '#attendance-form' : '#attendance-filter' }}"
                        class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Lançar faltas
                    </a>
                </div>

                <div class="dashboard-card mb-3" id="attendance-filter">
                    <div class="dashboard-card-body">
                        <form action="{{ route('attendances.index') }}" method="GET"
                            class="row g-3 align-items-end">
                            <div class="col-lg-7">
                                <label for="teaching_assignment_id" class="form-label">Atribuição</label>
                                <select name="teaching_assignment_id" id="teaching_assignment_id"
                                    class="form-select" required>
                                    <option value="">Selecione uma atribuição...</option>
                                    @foreach ($assignments as $assignment)
                                        <option value="{{ $assignment->id }}"
                                            @selected($assignmentId === (string) $assignment->id)>
                                            {{ $assignment->schoolClass->classLevel?->classLevelName }}
                                            {{ $assignment->schoolClass->className }} |
                                            {{ $assignment->subject->name }} |
                                            {{ $assignment->academicYear->designation }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label for="date" class="form-label">Data</label>
                                <input type="date" name="date" id="date" class="form-control"
                                    value="{{ $date !== '' ? $date : now()->toDateString() }}" required>
                            </div>
                            <div class="col-lg-2">
                                <button type="submit" class="btn btn-primary w-100">Pesquisar</button>
                            </div>
                        </form>
                    </div>
                </div>

                @if ($selectedAssignment && $date !== '')
                    <div class="dashboard-card" id="attendance-form">
                        <div class="dashboard-card-body border-bottom">
                            <h2 class="h5 mb-0">
                                {{ $selectedAssignment->subject->name }} —
                                {{ $selectedAssignment->schoolClass->classLevel?->classLevelName }}
                                {{ $selectedAssignment->schoolClass->className }}
                                <span class="text-muted fw-normal">({{ \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') }})</span>
                            </h2>
                        </div>
                        <form action="{{ route('attendances.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="teaching_assignment_id" value="{{ $selectedAssignment->id }}">
                            <input type="hidden" name="date" value="{{ $date }}">

                            <div class="table-responsive admin-entity-list-container">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">N.º estudante</th>
                                            <th scope="col">Nome</th>
                                            <th scope="col" class="text-center">Faltas na disciplina</th>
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
                                                    Não existem alunos nesta turma.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($registrations->isNotEmpty())
                                <div class="dashboard-card-body text-end">
                                    <button type="submit" class="btn btn-primary">Guardar faltas</button>
                                </div>
                            @endif
                        </form>
                    </div>
                @endif
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
