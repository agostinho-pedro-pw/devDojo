@extends('layouts._admin.account')

@section('title', 'Portal do aluno - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="student-title">
                <h1 class="h4 mb-3" id="student-title">Portal do aluno</h1>
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nome</dt>
                    <dd class="col-sm-9">{{ $registration->fullName }}</dd>
                    <dt class="col-sm-3">Número de estudante</dt>
                    <dd class="col-sm-9">{{ $registration->studentId }}</dd>
                    <dt class="col-sm-3">Curso</dt>
                    <dd class="col-sm-9">{{ $registration->course?->courseName ?? '—' }}</dd>
                    <dt class="col-sm-3">Turma</dt>
                    <dd class="col-sm-9">{{ $registration->schoolClass?->className ?? '—' }}</dd>
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $registration->email }}</dd>
                </dl>
            </section>
        </div>

        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="scores-title">
                <h2 class="h5 mb-3" id="scores-title">As minhas notas</h2>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Disciplina</th>
                                <th>Ano letivo</th>
                                <th>Trimestre</th>
                                <th>MAC</th>
                                <th>NPT</th>
                                <th>Média</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($scores as $score)
                                <tr>
                                    <td>{{ $score->teachingAssignment?->subject?->name ?? '—' }}</td>
                                    <td>{{ $score->teachingAssignment?->academicYear?->designation ?? '—' }}</td>
                                    <td>{{ $score->trimester }}.º</td>
                                    <td>{{ number_format((float) $score->mac, 2, ',', '.') }}</td>
                                    <td>{{ number_format((float) $score->npt, 2, ',', '.') }}</td>
                                    <td>{{ number_format($score->trimesterAverage(), 2, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Ainda não existem notas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="attendance-title">
                <h2 class="h5 mb-3" id="attendance-title">As minhas faltas</h2>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Disciplina</th>
                                <th>Justificação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->date->format('d/m/Y') }}</td>
                                    <td>{{ $attendance->teachingAssignment?->subject?->name ?? '—' }}</td>
                                    <td>{{ $attendance->justified ? 'Justificada' : 'Não justificada' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Não existem faltas registadas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="report-card-title">
                <h2 class="h5 mb-3" id="report-card-title">Boletins</h2>
                @forelse ($academicYears as $academicYear)
                    <a class="btn btn-outline-primary me-2 mb-2"
                        href="{{ route('student.portal.reportCard', ['academic_year_id' => $academicYear->id]) }}">
                        Baixar boletim {{ $academicYear->designation }}
                    </a>
                @empty
                    <p class="text-muted mb-0">Ainda não existem boletins disponíveis.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
