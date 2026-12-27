@extends('layouts._admin.account')

@section('title', 'Faltas - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="attendance-title">
                <h1 class="h4 mb-1" id="attendance-title">
                    <i class="bi bi-calendar2-x text-primary me-2" aria-hidden="true"></i>As minhas faltas
                </h1>
                <p class="text-muted mb-0">Registos de faltas agrupados por disciplina.</p>
            </section>
        </div>
        @forelse ($attendancesBySubject as $subject => $subjectAttendances)
            <div class="col-12">
                <section class="dashboard-card p-4" aria-labelledby="attendance-subject-{{ $loop->index }}">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
                        <h2 class="h5 mb-0" id="attendance-subject-{{ $loop->index }}">{{ $subject }}</h2>
                        <span class="badge bg-primary">
                            {{ $subjectAttendances->count() }}
                            {{ $subjectAttendances->count() === 1 ? 'falta' : 'faltas' }}
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Data</th>
                                    <th scope="col">Justificação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subjectAttendances as $attendance)
                                    <tr>
                                        <td>{{ $attendance->date->format('d/m/Y') }}</td>
                                        <td>{{ $attendance->justified ? 'Justificada' : 'Não justificada' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        @empty
            <div class="col-12">
                <section class="dashboard-card p-4">
                    <p class="text-muted mb-0">Não existem faltas registadas.</p>
                </section>
            </div>
        @endforelse
    </div>
@endsection
