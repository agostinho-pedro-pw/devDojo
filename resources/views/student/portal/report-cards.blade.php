@extends('layouts._admin.account')

@section('title', 'Boletim - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="report-cards-title">
                <h1 class="h4 mb-1" id="report-cards-title">
                    <i class="bi bi-file-earmark-medical text-primary me-2" aria-hidden="true"></i>Boletim
                </h1>
                <p class="text-muted mb-0">Pré-visualização das notas e médias incluídas no boletim.</p>
            </section>
        </div>
        @forelse ($academicYears as $academicYear)
            @php($pauta = $pautas[$academicYear->id] ?? ['subjects' => [], 'result' => 'incompleto'])
            <div class="col-12">
                <section class="dashboard-card p-4" aria-labelledby="report-card-year-{{ $academicYear->id }}">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
                        <div>
                            <h2 class="h5 mb-1" id="report-card-year-{{ $academicYear->id }}">
                                Ano lectivo {{ $academicYear->designation }}
                            </h2>
                            <p class="text-muted mb-0">
                                {{ $registration->fullName }} · {{ $registration->studentId }}
                            </p>
                        </div>
                        <a class="btn btn-outline-primary flex-shrink-0"
                            href="{{ route('student.portal.reportCard', ['academic_year_id' => $academicYear->id]) }}">
                            <i class="bi bi-download me-1" aria-hidden="true"></i>Descarregar PDF
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-3">
                            <thead>
                                <tr>
                                    <th scope="col">Disciplina</th>
                                    <th scope="col">1.º trimestre</th>
                                    <th scope="col">2.º trimestre</th>
                                    <th scope="col">3.º trimestre</th>
                                    <th scope="col">Média final</th>
                                    <th scope="col">Faltas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pauta['subjects'] as $subjectResult)
                                    <tr>
                                        <td>{{ $subjectResult['subject']->name }}</td>
                                        @foreach ([1, 2, 3] as $trimester)
                                            <td>
                                                {{ $subjectResult['trimester_averages'][$trimester] === null
                                                    ? '—'
                                                    : number_format($subjectResult['trimester_averages'][$trimester], 2, ',', '.') }}
                                            </td>
                                        @endforeach
                                        <td>
                                            {{ $subjectResult['final_average'] === null
                                                ? 'Incompleto'
                                                : number_format($subjectResult['final_average'], 2, ',', '.') }}
                                        </td>
                                        <td>{{ $subjectResult['total_absences'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Ainda não existem disciplinas para este ano lectivo.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="mb-0">
                        Resultado final:
                        <strong>
                            {{ ['aprovado' => 'Aprovado', 'reprovado' => 'Reprovado', 'incompleto' => 'Incompleto'][$pauta['result']] }}
                        </strong>
                    </p>
                </section>
            </div>
        @empty
            <div class="col-12">
                <section class="dashboard-card p-4">
                    <p class="text-muted mb-0">Ainda não existem boletins disponíveis.</p>
                </section>
            </div>
        @endforelse
    </div>
@endsection
