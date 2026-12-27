@extends('layouts._admin.account')

@section('title', 'Minhas notas - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="scores-title">
                <h1 class="h4 mb-1" id="scores-title">
                    <i class="bi bi-journal-text text-primary me-2" aria-hidden="true"></i>Minhas notas
                </h1>
                <p class="text-muted mb-0">Notas organizadas por disciplina, ano lectivo e trimestre.</p>
            </section>
        </div>
        <div class="col-12">
            <section class="dashboard-card p-4" aria-label="Tabela de notas">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Ano lectivo</th>
                                <th scope="col">Disciplina</th>
                                <th scope="col">Trimestre</th>
                                <th scope="col">MAC</th>
                                <th scope="col">NPT</th>
                                <th scope="col">Média</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($scores as $score)
                                <tr>
                                    <td>{{ $score->teachingAssignment?->academicYear?->designation ?? '—' }}</td>
                                    <td>{{ $score->teachingAssignment?->subject?->name ?? '—' }}</td>
                                    <td>{{ $score->trimester }}.º</td>
                                    <td>{{ number_format((float) $score->mac, 2, ',', '.') }}</td>
                                    <td>{{ number_format((float) $score->npt, 2, ',', '.') }}</td>
                                    <td class="fw-semibold">
                                        {{ number_format($score->trimesterAverage(), 2, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Ainda não existem notas registadas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
