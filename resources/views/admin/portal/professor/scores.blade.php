@extends('layouts._admin.account')

@section('title', 'Lançar notas - sgSchool')

@section('account-content')
    <div class="row g-4">
        <div class="col-12">
            <section class="dashboard-card p-4" aria-labelledby="scores-title">
                <h1 class="h4 mb-1" id="scores-title">Lançar notas</h1>
                <p class="text-muted mb-0">Introduza P1, P2 e MAC numa escala de 0 a 20.</p>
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
                <form action="{{ route('professor.portal.scores') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-12 col-md-8">
                        <label for="teaching_assignment_id" class="form-label">Turma e disciplina</label>
                        <select name="teaching_assignment_id" id="teaching_assignment_id" class="form-select" required>
                            <option value="">Selecione uma atribuição...</option>
                            @foreach ($assignments as $assignment)
                                <option value="{{ $assignment->id }}"
                                    @selected($selectedAssignment?->id === $assignment->id)>
                                    {{ $assignment->schoolClass->className }} — {{ $assignment->subject->name }}
                                    ({{ $assignment->academicYear->designation }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="trimester" class="form-label">Trimestre</label>
                        <select name="trimester" id="trimester" class="form-select">
                            @foreach ([1 => '1.º', 2 => '2.º', 3 => '3.º'] as $number => $label)
                                <option value="{{ $number }}" @selected($trimester === $number)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Pesquisar</button>
                    </div>
                </form>
            </section>
        </div>

        @if ($selectedAssignment)
            <div class="col-12">
                <section class="dashboard-card p-4">
                    <h2 class="h5 mb-1">
                        {{ $selectedAssignment->schoolClass->className }} — {{ $selectedAssignment->subject->name }}
                    </h2>
                    <p class="text-muted mb-3">
                        {{ $selectedAssignment->academicYear->designation }} · {{ $trimester }}.º trimestre
                        · NNL significa Nota Não Lançada.
                    </p>

                    <form action="{{ route('professor.portal.scores.store', $selectedAssignment) }}" method="POST">
                        @csrf
                        <input type="hidden" name="trimester" value="{{ $trimester }}">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col">Aluno</th>
                                        <th scope="col">N.º de estudante</th>
                                        <th scope="col">P1</th>
                                        <th scope="col">P2</th>
                                        <th scope="col">MAC</th>
                                        <th scope="col">Média</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($registrations as $registration)
                                        @php($score = $registration->scores->first())
                                        @php($average = $score?->trimesterAverage() ?? 0.0)
                                        <tr>
                                            <td>
                                                {{ $registration->fullName }}
                                                <input type="hidden" name="scores[{{ $loop->index }}][registration_id]"
                                                    value="{{ $registration->id }}">
                                            </td>
                                            <td>{{ $registration->studentId }}</td>
                                            @foreach (['p1' => 'P1', 'p2' => 'P2', 'mac' => 'MAC'] as $field => $label)
                                                <td>
                                                    <label class="visually-hidden"
                                                        for="{{ $field }}-{{ $registration->id }}">{{ $label }} — {{ $registration->fullName }}</label>
                                                    <input class="form-control {{ $score?->{$field} === null
                                                        ? 'text-danger'
                                                        : ($score->{$field} >= 10 ? 'text-primary' : 'text-danger') }}"
                                                        type="number" min="0" max="20"
                                                        step="0.01" id="{{ $field }}-{{ $registration->id }}"
                                                        name="scores[{{ $loop->parent->index }}][{{ $field }}]"
                                                        value="{{ old('scores.'.$loop->parent->index.'.'.$field, $score?->{$field}) }}"
                                                        placeholder="NNL">
                                                </td>
                                            @endforeach
                                            <td class="fw-semibold {{ $average >= 10 ? 'text-primary' : 'text-danger' }}">
                                                {{ number_format($average, 2, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Ainda não há alunos nesta turma.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($registrations->isNotEmpty())
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1" aria-hidden="true"></i>Guardar notas
                            </button>
                        @endif
                    </form>
                </section>
            </div>
        @endif
    </div>
@endsection
