@extends('layouts._admin.account')

@section('title', 'Faltas - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="attendance-title">
                <h1 class="h4 mb-1" id="attendance-title">Faltas</h1>
                <p class="text-muted mb-0">Marque e consulte faltas por turma e disciplina.</p>
            </section>
        </div>

        @if ($errors->any())
            <div class="col-12">
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="col-12">
            <section class="dashboard-card p-4">
                <form action="{{ route('professor.portal.attendance') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-12 col-md-7">
                        <label for="teaching_assignment_id" class="form-label">Turma e disciplina</label>
                        <select name="teaching_assignment_id" id="teaching_assignment_id" class="form-select" required>
                            <option value="">Selecione uma atribuição...</option>
                            @foreach ($assignments as $assignment)
                                <option value="{{ $assignment->id }}"
                                    @selected($selectedAssignment?->id === $assignment->id)>
                                    {{ $assignment->schoolClass->className }} — {{ $assignment->subject->name }}
                                    ({{ $assignment->academicYear->designation }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="date" class="form-label">Data</label>
                        <input type="date" name="date" id="date" class="form-control" value="{{ $selectedDate }}" required>
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Pesquisar</button>
                    </div>
                </form>
            </section>
        </div>

        @if ($selectedAssignment)
            <div class="col-12">
                <section class="dashboard-card p-4">
                    <h2 class="h5 mb-1">
                        {{ $selectedAssignment->schoolClass->className }} — {{ $selectedAssignment->subject->name }}
                    </h2>
                    <p class="text-muted mb-3">
                        Assinale os alunos ausentes em {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('d/m/Y') }}.
                    </p>

                    <form action="{{ route('professor.portal.attendance.store', $selectedAssignment) }}" method="POST">
                        @csrf
                        <input type="hidden" name="date" value="{{ $selectedDate }}">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col">Aluno</th>
                                        <th scope="col">N.º de estudante</th>
                                        <th scope="col">Ausente</th>
                                        <th scope="col">Falta justificada</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($registrations as $registration)
                                        @php($attendance = $markedByRegistration->get($registration->id))
                                        <tr>
                                            <td>{{ $registration->fullName }}</td>
                                            <td>{{ $registration->studentId }}</td>
                                            <td>
                                                <input class="form-check-input" type="checkbox"
                                                    name="absent_registration_ids[]" value="{{ $registration->id }}"
                                                    id="absent-{{ $registration->id }}" @checked($attendance)>
                                                <label class="visually-hidden" for="absent-{{ $registration->id }}">
                                                    Marcar {{ $registration->fullName }} como ausente
                                                </label>
                                            </td>
                                            <td>
                                                <input class="form-check-input" type="checkbox"
                                                    name="justified[{{ $registration->id }}]" value="1"
                                                    id="justified-{{ $registration->id }}"
                                                    @checked($attendance?->justified)>
                                                <label class="visually-hidden" for="justified-{{ $registration->id }}">
                                                    Justificar falta de {{ $registration->fullName }}
                                                </label>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                Ainda não há alunos nesta turma.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($registrations->isNotEmpty())
                            <button type="submit" class="btn btn-primary">Guardar faltas</button>
                        @endif
                    </form>
                </section>
            </div>

            <div class="col-12">
                <section class="dashboard-card p-4">
                    <h2 class="h5 mb-3">Histórico de faltas</h2>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Data</th>
                                    <th scope="col">Aluno</th>
                                    <th scope="col">N.º de estudante</th>
                                    <th scope="col">Justificação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendanceHistory as $attendance)
                                    <tr>
                                        <td>{{ $attendance->date->format('d/m/Y') }}</td>
                                        <td>{{ $attendance->registration->fullName }}</td>
                                        <td>{{ $attendance->registration->studentId }}</td>
                                        <td>{{ $attendance->justified ? 'Justificada' : 'Não justificada' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            Não existem faltas registadas nesta atribuição.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        @endif
    </div>
@endsection
