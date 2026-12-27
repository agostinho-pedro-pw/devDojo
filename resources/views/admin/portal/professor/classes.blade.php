@extends('layouts._admin.account')

@section('title', 'Minhas turmas - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="classes-title">
                <h1 class="h4 mb-1" id="classes-title">Minhas turmas</h1>
                <p class="text-muted mb-0">Alunos e disciplinas das turmas que lhe foram atribuídas.</p>
            </section>
        </div>

        @forelse ($classCards as $classCard)
            @php($schoolClass = $classCard['schoolClass'])
            <div class="col-12">
                <section class="dashboard-card p-4" aria-labelledby="class-{{ $schoolClass->id }}">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1" id="class-{{ $schoolClass->id }}">{{ $schoolClass->className }}</h2>
                            <p class="text-muted mb-0">
                                {{ $schoolClass->course->courseName }} —
                                {{ $schoolClass->classLevel?->classLevelName ?? '—' }} ·
                                {{ $schoolClass->room?->designation ?? 'Sem sala' }}
                            </p>
                        </div>
                        <span class="badge bg-primary align-self-start">
                            {{ $classCard['registrations']->count() }}
                            {{ $classCard['registrations']->count() === 1 ? 'aluno' : 'alunos' }}
                        </span>
                    </div>

                    <p class="mb-3">
                        @foreach ($classCard['assignments'] as $assignment)
                            <span class="badge bg-light text-dark border me-1">
                                {{ $assignment->subject->name }} · {{ $assignment->academicYear->designation }}
                            </span>
                        @endforeach
                    </p>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">N.º</th>
                                    <th scope="col">Aluno</th>
                                    <th scope="col">N.º de estudante</th>
                                    <th scope="col">Contacto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($classCard['registrations'] as $registration)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $registration->fullName }}</td>
                                        <td>{{ $registration->studentId }}</td>
                                        <td>{{ $registration->phone ?? '—' }}</td>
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
