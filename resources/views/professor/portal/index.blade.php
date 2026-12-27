@extends('layouts._admin.account')

@section('title', 'Portal do professor - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="professor-title">
                <h1 class="h4 mb-3" id="professor-title">Portal do professor</h1>
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nome</dt>
                    <dd class="col-sm-9">{{ $professor->fullName }}</dd>
                    <dt class="col-sm-3">Número de funcionário</dt>
                    <dd class="col-sm-9">{{ $professor->employeeNumber ?? '—' }}</dd>
                    <dt class="col-sm-3">BI</dt>
                    <dd class="col-sm-9">{{ $professor->idCard }}</dd>
                    <dt class="col-sm-3">Disciplina principal</dt>
                    <dd class="col-sm-9">{{ $professor->subject?->name ?? '—' }}</dd>
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $professor->email ?? auth()->user()->username }}</dd>
                    <dt class="col-sm-3">Telefone</dt>
                    <dd class="col-sm-9">{{ $professor->phone ?? '—' }}</dd>
                    <dt class="col-sm-3">Morada</dt>
                    <dd class="col-sm-9">{{ $professor->address ?? '—' }}</dd>
                </dl>
            </section>
        </div>

        @forelse ($assignments as $assignment)
            <div class="col-12">
                <section class="dashboard-card p-4" aria-labelledby="assignment-{{ $assignment->id }}">
                    <h2 class="h5 mb-3" id="assignment-{{ $assignment->id }}">
                        {{ $assignment->subject->name }} — {{ $assignment->schoolClass->className }}
                    </h2>
                    <dl class="row">
                        <dt class="col-sm-3">Ano lectivo</dt>
                        <dd class="col-sm-9">{{ $assignment->academicYear->designation }}</dd>
                        <dt class="col-sm-3">Curso e classe</dt>
                        <dd class="col-sm-9">
                            {{ $assignment->schoolClass->course->courseName }} —
                            {{ $assignment->schoolClass->classLevel?->classLevelName ?? '—' }}
                        </dd>
                        <dt class="col-sm-3">Sala e turno</dt>
                        <dd class="col-sm-9">
                            {{ $assignment->schoolClass->room?->designation ?? '—' }} —
                            {{ \App\Models\Registration::SHIFTS[$assignment->schoolClass->period] ?? $assignment->schoolClass->period }}
                        </dd>
                    </dl>

                    <h3 class="h6 mt-4">Alunos, notas e faltas</h3>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Aluno</th>
                                    <th>N.º de estudante</th>
                                    <th>Notas</th>
                                    <th>Faltas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($registrations->where('schoolClassId', $assignment->school_class_id) as $registration)
                                    @php($scores = $registration->scores->where('teaching_assignment_id', $assignment->id))
                                    @php($attendances = $registration->attendances->where('teaching_assignment_id', $assignment->id))
                                    <tr>
                                        <td>{{ $registration->fullName }}</td>
                                        <td>{{ $registration->studentId }}</td>
                                        <td>
                                            @forelse ($scores as $score)
                                                <span class="d-block">
                                                    {{ $score->trimester }}.º trimestre:
                                                    {{ $score->trimesterAverage() === null
                                                        ? 'NNL'
                                                        : number_format($score->trimesterAverage(), 2, ',', '.') }}
                                                </span>
                                            @empty
                                                <span class="text-muted">Sem notas</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ($attendances as $attendance)
                                                <span class="d-block">
                                                    {{ $attendance->date->format('d/m/Y') }}
                                                    ({{ $attendance->justified ? 'justificada' : 'não justificada' }})
                                                </span>
                                            @empty
                                                <span class="text-muted">Sem faltas</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Ainda não há alunos nesta turma.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        @empty
            <div class="col-12">
                <section class="dashboard-card p-4">
                    <p class="text-muted mb-0">Ainda não existem turmas atribuídas ao seu perfil.</p>
                </section>
            </div>
        @endforelse
    </div>
@endsection
