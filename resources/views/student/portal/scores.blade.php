@extends('layouts._admin.account')

@section('title', 'Minhas notas - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="scores-title">
                <h1 class="h4 mb-1" id="scores-title">
                    <i class="bi bi-journal-text text-primary me-2" aria-hidden="true"></i>Minhas notas
                </h1>
                <p class="mb-1">{{ $registration->fullName }}</p>
                <p class="text-muted mb-2">N.º de estudante: {{ $registration->studentId }}</p>
                <p class="text-muted mb-0"><strong>NNL</strong> significa Nota Não Lançada.</p>
            </section>
        </div>
        @foreach ([1 => 'I', 2 => 'II', 3 => 'III'] as $trimester => $trimesterLabel)
            <div class="col-12">
                <section class="dashboard-card p-4" aria-labelledby="trimester-{{ $trimester }}">
                    <h2 class="h5 mb-3" id="trimester-{{ $trimester }}">{{ $trimesterLabel }} Trimestre</h2>
                    <div class="row g-3">
                        @forelse ($scoreCardsByTrimester->get($trimester, collect()) as $scoreCard)
                            @php($score = $scoreCard['score'])
                            <div class="col-12 col-lg-4">
                                <article class="dashboard-card p-3 h-100">
                                    <h3 class="h6 mb-1">{{ $scoreCard['assignment']->subject?->name ?? '—' }}</h3>
                                    <p class="small text-muted mb-3">
                                        {{ $scoreCard['assignment']->academicYear?->designation ?? '—' }}
                                    </p>
                                    <dl class="row mb-0">
                                        @foreach (['P1' => 'p1', 'P2' => 'p2', 'MAC' => 'mac'] as $label => $field)
                                            <dt class="col-6">{{ $label }}</dt>
                                            <dd class="col-6 text-end">
                                                {{ $score?->{$field} === null
                                                    ? 'NNL'
                                                    : number_format((float) $score->{$field}, 2, ',', '.') }}
                                            </dd>
                                        @endforeach
                                        @php($trimesterAverage = $score?->trimesterAverage())
                                        <dt class="col-6">Média</dt>
                                        <dd class="col-6 text-end fw-bold {{ $trimesterAverage === null ? 'text-muted' : ($trimesterAverage >= 10 ? 'text-success' : 'text-danger') }}">
                                            {{ $trimesterAverage === null
                                                ? 'NNL'
                                                : number_format($trimesterAverage, 2, ',', '.') }}
                                        </dd>
                                    </dl>
                                </article>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-muted mb-0">Ainda não existem disciplinas atribuídas.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        @endforeach
    </div>
@endsection
