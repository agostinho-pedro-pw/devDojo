@extends('layouts._admin.account')

@section('title', 'Pauta - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="grade-sheet-title">
                <h1 class="h4 mb-1" id="grade-sheet-title">
                    <i class="bi bi-table text-primary me-2" aria-hidden="true"></i>Pauta
                </h1>
                <p class="text-muted mb-0">Médias finais e resultado por ano lectivo.</p>
            </section>
        </div>
        @forelse ($academicYears as $academicYear)
            @php($gradeSheet = $gradeSheets[$academicYear->id] ?? ['subjects' => [], 'result' => 'incompleto'])
            <div class="col-12">
                <section class="dashboard-card p-4" aria-labelledby="grade-sheet-year-{{ $academicYear->id }}">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
                        <h2 class="h5 mb-0" id="grade-sheet-year-{{ $academicYear->id }}">
                            Ano lectivo {{ $academicYear->designation }}
                        </h2>
                        <a class="btn btn-outline-primary flex-shrink-0"
                            href="{{ route('student.portal.reportCard', ['academic_year_id' => $academicYear->id]) }}">
                            <i class="bi bi-download me-1" aria-hidden="true"></i>Descarregar PDF
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-3">
                            <thead>
                                <tr>
                                    <th scope="col">Disciplina</th>
                                    <th scope="col">1.º trimestre</th>
                                    <th scope="col">2.º trimestre</th>
                                    <th scope="col">3.º trimestre</th>
                                    <th scope="col">Média final</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($gradeSheet['subjects'] as $subjectResult)
                                    <tr>
                                        <td>{{ $subjectResult['subject']->name }}</td>
                                        @foreach ([1, 2, 3] as $trimester)
                                            <td class="{{ $subjectResult['trimester_averages'][$trimester] >= 10
                                                ? 'text-primary'
                                                : 'text-danger' }}">
                                                {{ number_format($subjectResult['trimester_averages'][$trimester], 2, ',', '.') }}
                                            </td>
                                        @endforeach
                                        <td class="fw-semibold {{ $subjectResult['final_average'] >= 10
                                            ? 'text-primary'
                                            : 'text-danger' }}">
                                            {{ number_format($subjectResult['final_average'], 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Ainda não existem notas na pauta.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="mb-0">
                        Resultado anual:
                        <strong>
                            {{ ['aprovado' => 'Aprovado', 'reprovado' => 'Reprovado', 'incompleto' => 'Em curso'][$gradeSheet['result']] }}
                        </strong>
                    </p>
                </section>
            </div>
        @empty
            <div class="col-12">
                <section class="dashboard-card p-4">
                    <p class="text-muted mb-0">Ainda não existem pautas disponíveis.</p>
                </section>
            </div>
        @endforelse
    </div>
@endsection
