@extends('layouts._admin.account')

@section('title', 'Início - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="student-home-title">
                <h1 class="h4 mb-1" id="student-home-title">Resumo do aluno</h1>
                <p class="text-muted mb-0">Bem-vindo(a), {{ $registration->fullName }}.</p>
            </section>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Nome">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-person-circle fs-3 text-primary" aria-hidden="true"></i>
                    <div class="text-break">
                        <p class="text-muted small mb-1">Nome</p>
                        <p class="fw-semibold mb-0">{{ $registration->fullName }}</p>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Curso">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-mortarboard fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <p class="text-muted small mb-1">Curso</p>
                        <p class="fw-semibold mb-0">{{ $registration->course?->courseName ?? '—' }}</p>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Classe">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-journal-bookmark fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <p class="text-muted small mb-1">Classe</p>
                        <p class="fw-semibold mb-0">
                            {{ $registration->schoolClass->classLevel?->classLevelName ?? '—' }}
                        </p>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Turma">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-people fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <p class="text-muted small mb-1">Turma</p>
                        <p class="fw-semibold mb-0">{{ $registration->schoolClass->className }}</p>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Sala">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-door-open fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <p class="text-muted small mb-1">Sala</p>
                        <p class="fw-semibold mb-0">{{ $registration->schoolClass->room?->designation ?? '—' }}</p>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Turno">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-clock fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <p class="text-muted small mb-1">Turno</p>
                        <p class="fw-semibold mb-0">
                            {{ \App\Models\Registration::SHIFTS[$registration->schoolClass->period]
                                ?? $registration->schoolClass->period }}
                        </p>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Média">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-graph-up-arrow fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <p class="text-muted small mb-1">Média</p>
                        <p class="fw-semibold mb-0">
                            {{ $average === null ? '—' : number_format($average, 2, ',', '.') }}
                        </p>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="dashboard-card p-3 h-100" aria-label="Total de faltas">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-calendar2-x fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <p class="text-muted small mb-1">Total de faltas</p>
                        <p class="fw-semibold mb-0">{{ $attendances->count() }}</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
