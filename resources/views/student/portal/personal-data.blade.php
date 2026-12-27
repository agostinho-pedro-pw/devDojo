@extends('layouts._admin.account')

@section('title', 'Meus dados - sgSchool')

@section('account-content')
    @php
        $nameParts = preg_split('/\s+/', trim($registration->fullName ?? '')) ?: [];
        $initials = mb_substr($nameParts[0] ?? '', 0, 1);
        $initials .= count($nameParts) > 1
            ? mb_substr($nameParts[array_key_last($nameParts)], 0, 1)
            : '';
        $initials = mb_strtoupper($initials ?: '?');
        $shift = $registration->schoolClass->period;
    @endphp

    <div class="row g-3">
        <div class="col-12">
            <section class="dashboard-card p-3" aria-labelledby="personal-data-title">
                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                    {{-- Sem foto da matrícula, o círculo apresenta as iniciais do aluno. --}}
                    @if (filled($registration->photoPath))
                        <img
                            src="{{ asset('storage/'.$registration->photoPath) }}"
                            alt="Foto de {{ $registration->fullName }}"
                            class="rounded-circle border flex-shrink-0"
                            style="width: 104px; height: 104px; object-fit: cover;"
                        >
                    @else
                        <div
                            class="rounded-circle border bg-light text-primary d-flex align-items-center justify-content-center flex-shrink-0 fs-2 fw-semibold"
                            style="width: 104px; height: 104px;"
                            role="img"
                            aria-label="Iniciais de {{ $registration->fullName }}"
                        >
                            {{ $initials }}
                        </div>
                    @endif

                    <div class="flex-grow-1 w-100">
                        <p class="text-muted small mb-1">Perfil do aluno</p>
                        <h1 class="h4 mb-2 text-center text-md-start" id="personal-data-title">Meus dados</h1>
                        <h2 class="h3 mb-2 text-center text-md-start">
                            {{ filled($registration->fullName) ? $registration->fullName : 'Não informado' }}
                        </h2>

                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-person-vcard text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Número de estudante</p>
                                <p class="fw-semibold mb-0">
                                    {{ filled($registration->studentId) ? $registration->studentId : 'Não informado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="dashboard-card p-3" aria-labelledby="academic-info-title">
                <h2 class="h5 mb-3" id="academic-info-title">
                    <i class="bi bi-mortarboard text-primary me-2" aria-hidden="true"></i>Dados académicos
                </h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
                    <div class="col">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-mortarboard text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Curso</p>
                                <p class="fw-semibold mb-0">
                                    {{ filled($registration->course?->courseName) ? $registration->course->courseName : 'Não informado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-journal-bookmark text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Classe</p>
                                <p class="fw-semibold mb-0">
                                    {{ filled($registration->schoolClass->classLevel?->classLevelName) ? $registration->schoolClass->classLevel->classLevelName : 'Não informado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-people text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Turma</p>
                                <p class="fw-semibold mb-0">
                                    {{ filled($registration->schoolClass->className) ? $registration->schoolClass->className : 'Não informado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-door-open text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Sala</p>
                                <p class="fw-semibold mb-0">
                                    {{ filled($registration->schoolClass->room?->designation) ? $registration->schoolClass->room->designation : 'Não informado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-clock text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Turno</p>
                                <p class="fw-semibold mb-0">
                                    {{ filled($shift) ? (\App\Models\Registration::SHIFTS[$shift] ?? $shift) : 'Não informado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-graph-up-arrow text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Média</p>
                                <p class="fw-semibold mb-0 {{ $average >= 10 ? 'text-primary' : 'text-danger' }}">
                                    {{ number_format($average, 2, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-calendar2-x text-primary mt-1" aria-hidden="true"></i>
                            <div class="text-break">
                                <p class="text-muted small mb-1">Total de faltas</p>
                                <p class="fw-semibold mb-0">{{ $attendances->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="dashboard-card p-3 h-100" aria-labelledby="personal-info-title">
                <h2 class="h5 mb-3" id="personal-info-title">
                    <i class="bi bi-person-vcard text-primary me-2" aria-hidden="true"></i>Dados pessoais
                </h2>
                <div class="d-grid gap-2">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-calendar-event text-primary mt-1" aria-hidden="true"></i>
                        <div>
                            <p class="text-muted small mb-1">Data de nascimento</p>
                            <p class="fw-semibold mb-0">
                                {{ $registration->dateOfBirth?->format('d/m/Y') ?? 'Não informado' }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-hourglass-split text-primary mt-1" aria-hidden="true"></i>
                        <div>
                            <p class="text-muted small mb-1">Idade</p>
                            <p class="fw-semibold mb-0">
                                {{ $registration->dateOfBirth?->age ?? 'Não informado' }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-gender-ambiguous text-primary mt-1" aria-hidden="true"></i>
                        <div>
                            <p class="text-muted small mb-1">Sexo</p>
                            <p class="fw-semibold mb-0">
                                {{ filled($registration->gender) ? $registration->gender : 'Não informado' }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-card-text text-primary mt-1" aria-hidden="true"></i>
                        <div>
                            <p class="text-muted small mb-1">Bilhete de identidade</p>
                            <p class="fw-semibold mb-0">
                                {{ filled($registration->idCard) ? $registration->idCard : 'Não informado' }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="dashboard-card p-3 h-100" aria-labelledby="contact-info-title">
                <h2 class="h5 mb-3" id="contact-info-title">
                    <i class="bi bi-telephone text-primary me-2" aria-hidden="true"></i>Contactos
                </h2>
                <div class="d-grid gap-2">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-telephone text-primary mt-1" aria-hidden="true"></i>
                        <div class="text-break">
                            <p class="text-muted small mb-1">Telefone</p>
                            <p class="fw-semibold mb-0">
                                {{ filled($registration->phone) ? $registration->phone : 'Não informado' }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-envelope text-primary mt-1" aria-hidden="true"></i>
                        <div class="text-break">
                            <p class="text-muted small mb-1">Email</p>
                            <p class="fw-semibold mb-0">
                                {{ filled($registration->email) ? $registration->email : 'Não informado' }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="dashboard-card p-3 h-100" aria-labelledby="guardian-info-title">
                <h2 class="h5 mb-3" id="guardian-info-title">
                    <i class="bi bi-people text-primary me-2" aria-hidden="true"></i>Encarregados
                </h2>
                <div class="d-grid gap-2">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-person text-primary mt-1" aria-hidden="true"></i>
                        <div class="text-break">
                            <p class="text-muted small mb-1">Nome do pai</p>
                            <p class="fw-semibold mb-0">
                                {{ filled($registration->fatherName) ? $registration->fatherName : 'Não informado' }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-person text-primary mt-1" aria-hidden="true"></i>
                        <div class="text-break">
                            <p class="text-muted small mb-1">Nome da mãe</p>
                            <p class="fw-semibold mb-0">
                                {{ filled($registration->motherName) ? $registration->motherName : 'Não informado' }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-telephone text-primary mt-1" aria-hidden="true"></i>
                        <div class="text-break">
                            <p class="text-muted small mb-1">Telefone do encarregado</p>
                            <p class="fw-semibold mb-0">
                                {{ filled($registration->guardianPhone) ? $registration->guardianPhone : 'Não informado' }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
