@extends('layouts._admin.account')

@section('title', 'Meus dados - sgSchool')

@section('account-content')
    @php($initials = collect(explode(' ', trim($professor->fullName)))->filter()->take(2)->map(fn (string $name): string => mb_strtoupper(mb_substr($name, 0, 1)))->implode(''))
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="professor-profile-title">
                <h1 class="h4 mb-4" id="professor-profile-title">Meus dados</h1>
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">
                    @if ($professor->photoPath)
                        <img class="rounded-circle object-fit-cover" width="88" height="88"
                            src="{{ asset('storage/'.$professor->photoPath) }}" alt="Fotografia de {{ $professor->fullName }}">
                    @else
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                            style="width: 88px; height: 88px; font-size: 1.5rem" aria-label="Iniciais {{ $initials }}">
                            {{ $initials }}
                        </div>
                    @endif
                    <div>
                        <h2 class="h5 mb-1">{{ $professor->fullName }}</h2>
                        <p class="text-muted mb-0">N.º de processo: {{ $professor->employeeNumber ?? '—' }}</p>
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-3">BI</dt>
                    <dd class="col-sm-9">{{ $professor->idCard ?: '—' }}</dd>
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $professor->email ?? auth()->user()->username }}</dd>
                    <dt class="col-sm-3">Telefone</dt>
                    <dd class="col-sm-9">{{ $professor->phone ?? '—' }}</dd>
                    <dt class="col-sm-3">Morada</dt>
                    <dd class="col-sm-9">{{ $professor->address ?? '—' }}</dd>
                </dl>
            </section>
        </div>

        <div class="col-12 col-md-4">
            <section class="dashboard-card p-4 h-100">
                <h2 class="h6 text-muted">Total de alunos</h2>
                <p class="display-6 mb-0">{{ $totalStudents }}</p>
            </section>
        </div>
        <div class="col-12 col-md-4">
            <section class="dashboard-card p-4 h-100">
                <h2 class="h6 text-muted">Disciplinas</h2>
                <ul class="mb-0">
                    @forelse ($subjects as $subject)
                        <li>{{ $subject->name }}</li>
                    @empty
                        <li class="text-muted">Sem disciplinas atribuídas.</li>
                    @endforelse
                </ul>
            </section>
        </div>
        <div class="col-12 col-md-4">
            <section class="dashboard-card p-4 h-100">
                <h2 class="h6 text-muted">Turmas</h2>
                <ul class="mb-0">
                    @forelse ($schoolClasses as $schoolClass)
                        <li>{{ $schoolClass->className }}</li>
                    @empty
                        <li class="text-muted">Sem turmas atribuídas.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        @forelse ($assignments as $assignment)
            <div class="col-12 col-lg-6">
                <section class="dashboard-card p-4 h-100">
                    <h2 class="h5 mb-3">
                        {{ $assignment->subject->name }} — {{ $assignment->schoolClass->className }}
                    </h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Ano lectivo</dt>
                        <dd class="col-sm-8">{{ $assignment->academicYear->designation }}</dd>
                        <dt class="col-sm-4">Curso e classe</dt>
                        <dd class="col-sm-8">
                            {{ $assignment->schoolClass->course->courseName }} —
                            {{ $assignment->schoolClass->classLevel?->classLevelName ?? '—' }}
                        </dd>
                        <dt class="col-sm-4">Sala e turno</dt>
                        <dd class="col-sm-8">
                            {{ $assignment->schoolClass->room?->designation ?? '—' }} —
                            {{ \App\Models\Registration::SHIFTS[$assignment->schoolClass->period] ?? $assignment->schoolClass->period }}
                        </dd>
                    </dl>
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
