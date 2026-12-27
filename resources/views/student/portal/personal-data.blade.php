@extends('layouts._admin.account')

@section('title', 'Meus dados - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="personal-data-title">
                <h1 class="h4 mb-1" id="personal-data-title">
                    <i class="bi bi-person-vcard text-primary me-2" aria-hidden="true"></i>Meus dados
                </h1>
                <p class="text-muted mb-0">Dados pessoais da matrícula {{ $registration->studentId }}.</p>
            </section>
        </div>
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="personal-info-title">
                <h2 class="h5 mb-3" id="personal-info-title">Dados pessoais</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4 col-lg-3">Nome completo</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->fullName }}</dd>
                    <dt class="col-sm-4 col-lg-3">Número de estudante</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->studentId }}</dd>
                    <dt class="col-sm-4 col-lg-3">Data de nascimento</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->dateOfBirth?->format('d/m/Y') ?? '—' }}</dd>
                    <dt class="col-sm-4 col-lg-3">Bilhete de identidade</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->idCard ?? '—' }}</dd>
                    <dt class="col-sm-4 col-lg-3">Sexo</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->gender ?? '—' }}</dd>
                    <dt class="col-sm-4 col-lg-3">Telefone</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->phone ?? '—' }}</dd>
                    <dt class="col-sm-4 col-lg-3">Email</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->email ?? '—' }}</dd>
                    <dt class="col-sm-4 col-lg-3">Nome do pai</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->fatherName ?? '—' }}</dd>
                    <dt class="col-sm-4 col-lg-3">Nome da mãe</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->motherName ?? '—' }}</dd>
                    <dt class="col-sm-4 col-lg-3">Telefone do encarregado</dt>
                    <dd class="col-sm-8 col-lg-9">{{ $registration->guardianPhone ?? '—' }}</dd>
                </dl>
            </section>
        </div>
    </div>
@endsection
