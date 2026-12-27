@extends('layouts._admin.account')

@section('title', 'Pauta - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="grade-sheet-title">
                <h1 class="h4 mb-1" id="grade-sheet-title">Pauta</h1>
                <p class="text-muted mb-0">Médias e resultado das disciplinas que lhe foram atribuídas.</p>
            </section>
        </div>

        @if ($errors->any())
            <div class="col-12">
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="col-12">
            <section class="dashboard-card p-4">
                <form action="{{ route('professor.portal.gradeSheet') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="academic_year_id" class="form-label">Ano lectivo</label>
                        <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                            <option value="">Selecione um ano...</option>
                            @foreach ($academicYears as $year)
                                <option value="{{ $year->id }}" @selected($academicYearId === $year->id)>
                                    {{ $year->designation }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="school_class_id" class="form-label">Turma</label>
                        <select name="school_class_id" id="school_class_id" class="form-select" required>
                            <option value="">Selecione uma turma...</option>
                            @foreach ($schoolClasses as $schoolClass)
                                <option value="{{ $schoolClass->id }}" @selected($schoolClassId === $schoolClass->id)>
                                    {{ $schoolClass->className }} — {{ $schoolClass->course->courseName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Pesquisar</button>
                    </div>
                </form>
            </section>
        </div>

        @if ($selectedSchoolClass && $academicYear)
            <div class="col-12">
                <section class="dashboard-card p-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
                        <div>
                            <h2 class="h5 mb-1">{{ $selectedSchoolClass->className }}</h2>
                            <p class="text-muted mb-0">
                                {{ $academicYear->designation }} — {{ $selectedSchoolClass->course->courseName }}
                            </p>
                        </div>
                        <a class="btn btn-outline-primary flex-shrink-0"
                            href="{{ route('professor.portal.gradeSheet.pdf', [
                                'academic_year_id' => $academicYearId,
                                'school_class_id' => $schoolClassId,
                            ]) }}">
                            <i class="bi bi-download me-1" aria-hidden="true"></i>Descarregar PDF
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-3">
                            <thead>
                                <tr>
                                    <th scope="col">Aluno</th>
                                    <th scope="col">N.º de estudante</th>
                                    @foreach ($rows->first()['subjects'] ?? [] as $subjectResult)
                                        @foreach ([1 => '1.º tri.', 2 => '2.º tri.', 3 => '3.º tri.'] as $trimester => $label)
                                            <th scope="col">{{ $subjectResult['subject']->name }} · {{ $label }}</th>
                                        @endforeach
                                        <th scope="col">{{ $subjectResult['subject']->name }} · média</th>
                                    @endforeach
                                    <th scope="col">Resultado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $row)
                                    <tr>
                                        <td>{{ $row['registration']->fullName }}</td>
                                        <td>{{ $row['registration']->studentId }}</td>
                                        @foreach ($row['subjects'] as $subjectResult)
                                            @foreach ($subjectResult['trimester_averages'] as $average)
                                                <td class="{{ $average >= 10 ? 'text-primary' : 'text-danger' }}">
                                                    {{ number_format($average, 2, ',', '.') }}
                                                </td>
                                            @endforeach
                                            <td class="{{ $subjectResult['final_average'] >= 10
                                                ? 'text-primary'
                                                : 'text-danger' }}">
                                                {{ number_format($subjectResult['final_average'], 2, ',', '.') }}
                                            </td>
                                        @endforeach
                                        <td>{{ $resultLabels[$row['result']] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ 3 + (count($rows->first()['subjects'] ?? []) * 4) }}"
                                            class="text-center text-muted py-4">
                                            Ainda não existem alunos nesta turma.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="mb-0">
                        Resultados:
                        <strong>{{ $resultLabels['aprovado'] }}: {{ $summary['aprovado'] }}</strong> ·
                        <strong>{{ $resultLabels['reprovado'] }}: {{ $summary['reprovado'] }}</strong> ·
                        <strong>{{ $resultLabels['incompleto'] }}: {{ $summary['incompleto'] }}</strong>
                    </p>
                    <p class="small text-muted mt-2 mb-0">
                        A média final é a média das três médias trimestrais; notas em falta contam como zero.
                        O resultado fica incompleto enquanto houver notas por lançar.
                    </p>
                </section>
            </div>
        @endif
    </div>
@endsection
