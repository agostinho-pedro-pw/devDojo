@extends('layouts._admin.main')

@section('title', 'Notas - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
@endsection

@section('content')
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($assignmentId !== '')
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <h1 class="h3 fw-bold mb-1">
                                {{ $selectedAssignment->schoolClass->classLevel?->classLevelName }}
                                {{ $selectedAssignment->schoolClass->className }} —
                                {{ $selectedAssignment->subject->name }}
                            </h1>
                            <p class="text-muted mb-0">
                                Professor: {{ $selectedAssignment->professor->fullName }} |
                                Ano letivo: {{ $selectedAssignment->academicYear->designation }}
                            </p>
                        </div>
                        <a href="{{ route('scores.index', ['trimester' => $trimester, 'search' => $search]) }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Voltar
                        </a>
                    </div>

                    <div class="dashboard-card mb-3" id="scores-filter">
                        <div class="dashboard-card-body">
                            <form action="{{ route('scores.index') }}" method="GET" class="row g-3 align-items-end">
                                <input type="hidden" name="teaching_assignment_id" value="{{ $assignmentId }}">
                                <div class="col-sm-8 col-md-5 col-lg-3">
                                    <label for="trimester" class="form-label">Trimestre</label>
                                    <select name="trimester" id="trimester" class="form-select" required>
                                        <option value="">Selecione...</option>
                                        @foreach ([1 => '1.º trimestre', 2 => '2.º trimestre', 3 => '3.º trimestre'] as $number => $label)
                                            <option value="{{ $number }}" @selected($trimester === (string) $number)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-8 col-md-5 col-lg-5">
                                    <label for="search" class="form-label">Pesquisar aluno</label>
                                    <div class="input-group">
                                        <input type="search" name="search" id="search" class="form-control"
                                            value="{{ $search }}" placeholder="Nome ou n.º de estudante">
                                        <a href="{{ route('scores.index', [
                                            'teaching_assignment_id' => $assignmentId,
                                            'trimester' => $trimester,
                                        ]) }}" class="btn btn-outline-secondary" role="button">Limpar</a>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-md-2 col-lg-2">
                                    <button type="submit" class="btn btn-primary w-100">Carregar notas</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if ($trimester === '')
                        <div class="alert alert-info" role="status">
                            Selecione um trimestre para consultar ou lançar notas.
                        </div>
                    @endif

                    <div class="dashboard-card admin-entity-list-container" id="scores-table">
                        <div class="table-responsive">
                            <table class="table admin-table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">N.º estudante</th>
                                        <th scope="col">Nome</th>
                                        <th scope="col">P1</th>
                                        <th scope="col">P2</th>
                                        <th scope="col">MAC</th>
                                        <th scope="col">Média trimestral</th>
                                        <th scope="col" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($registrations as $registration)
                                        @php($score = $scoresByRegistration->get($registration->id))
                                        @php($oldRegistrationId = old('registration_id'))
                                        <tr>
                                            <td>{{ $registration->studentId }}</td>
                                            <td>{{ $registration->fullName }}</td>
                                            <td>
                                                <input form="score-form-{{ $registration->id }}" type="number" name="p1"
                                                    min="0" max="20" step="0.01" class="form-control"
                                                    value="{{ (string) $oldRegistrationId === (string) $registration->id ? old('p1', $score?->p1) : $score?->p1 }}"
                                                    placeholder="0 a 20" @disabled($trimester === '')>
                                            </td>
                                            <td>
                                                <input form="score-form-{{ $registration->id }}" type="number" name="p2"
                                                    min="0" max="20" step="0.01" class="form-control"
                                                    value="{{ (string) $oldRegistrationId === (string) $registration->id ? old('p2', $score?->p2) : $score?->p2 }}"
                                                    placeholder="0 a 20" @disabled($trimester === '')>
                                            </td>
                                            <td>
                                                <input form="score-form-{{ $registration->id }}" type="number" name="mac"
                                                    min="0" max="20" step="0.01" class="form-control"
                                                    value="{{ (string) $oldRegistrationId === (string) $registration->id ? old('mac', $score?->mac) : $score?->mac }}"
                                                    placeholder="0 a 20" @disabled($trimester === '')>
                                            </td>
                                            <td>
                                                @if ($trimester === '')
                                                    <span class="text-muted">—</span>
                                                @elseif ($score)
                                                    @php($average = $score->trimesterAverage())
                                                    <span class="{{ $average === null ? 'text-muted' : ($average >= 10 ? 'text-success' : 'text-danger') }} fw-bold">
                                                        {{ $average === null ? 'NNL' : number_format($average, 2, ',', '.') }}
                                                    </span>
                                                @else
                                                    <span class="text-danger fw-bold">0,00</span>
                                                @endif
                                            </td>
                                            <td class="text-center text-nowrap">
                                                @if ($trimester !== '')
                                                    <x-admin.action-menu>
                                                        @if ($score)
                                                            <li>
                                                                <form id="score-form-{{ $registration->id }}"
                                                                    action="{{ route('scores.update', $score) }}" method="POST">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="hidden" name="registration_id"
                                                                        value="{{ $registration->id }}">
                                                                    <button type="submit" class="dropdown-item item-edit">
                                                                        <i class="bi bi-pencil me-2" aria-hidden="true"></i>
                                                                        Guardar notas
                                                                    </button>
                                                                </form>
                                                            </li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <form action="{{ route('scores.destroy', $score) }}" method="POST"
                                                                    onsubmit="return confirm('Eliminar as notas deste aluno?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="dropdown-item item-delete text-danger">
                                                                        <i class="bi bi-trash me-2" aria-hidden="true"></i>
                                                                        Eliminar notas
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @else
                                                            <li>
                                                                <form id="score-form-{{ $registration->id }}"
                                                                    action="{{ route('scores.store') }}" method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="registration_id"
                                                                        value="{{ $registration->id }}">
                                                                    <input type="hidden" name="teaching_assignment_id"
                                                                        value="{{ $assignmentId }}">
                                                                    <input type="hidden" name="trimester"
                                                                        value="{{ $trimester }}">
                                                                    <button type="submit" class="dropdown-item item-edit">
                                                                        <i class="bi bi-pencil me-2" aria-hidden="true"></i>
                                                                        Guardar notas
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                    </x-admin.action-menu>
                                                @else
                                                    <span class="text-muted">Selecione o trimestre</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                {{ $search !== '' ? 'Nenhum aluno encontrado' : 'Sem alunos nesta turma.' }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $registrations->links('admin.partials.pagination') }}
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <h1 class="h3 fw-bold mb-1">Notas</h1>
                            <p class="text-muted mb-0">Escolha uma atribuição para lançar ou corrigir notas.</p>
                        </div>
                    </div>

                    <div class="dashboard-card mb-3" id="scores-filter">
                        <div class="dashboard-card-body">
                            <label for="scoresSearch" class="form-label">
                                Pesquisar por turma, disciplina, professor ou curso
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                </span>
                                <input type="search" id="scoresSearch" class="form-control"
                                    value="{{ $search }}"
                                    placeholder="Pesquisar atribuições..."
                                    aria-label="Pesquisar por turma, disciplina, professor ou curso"
                                    @disabled($teachingAssignments->isEmpty())>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-card admin-entity-list-container">
                        <div class="table-responsive">
                            <table class="table admin-table table-custom table-striped table-hover align-middle mb-0"
                                id="scoresAssignmentTable" data-admin-client-pagination
                                data-search-input="#scoresSearch" data-pagination-empty="#noResultsRow">
                                <thead>
                                    <tr>
                                        <th scope="col">Turma</th>
                                        <th scope="col">Disciplina</th>
                                        <th scope="col">Professor</th>
                                        <th scope="col">Curso</th>
                                        <th scope="col">Ano letivo</th>
                                        <th scope="col" class="text-center">Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($teachingAssignments as $teachingAssignment)
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $teachingAssignment->schoolClass->classLevel?->classLevelName }}
                                                {{ $teachingAssignment->schoolClass->className }}
                                            </td>
                                            <td>{{ $teachingAssignment->subject->name }}</td>
                                            <td>{{ $teachingAssignment->professor->fullName }}</td>
                                            <td>{{ $teachingAssignment->schoolClass->course?->courseName ?? '—' }}</td>
                                            <td>{{ $teachingAssignment->academicYear->designation }}</td>
                                            <td class="text-center text-nowrap">
                                                <a href="{{ route('scores.index', [
                                                    'teaching_assignment_id' => $teachingAssignment->id,
                                                    'trimester' => $trimester,
                                                    'search' => $search,
                                                ]) }}" class="btn btn-sm btn-outline-primary">
                                                    Lançar notas
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                Nenhuma atribuição encontrada.
                                            </td>
                                        </tr>
                                    @endforelse
                                    <tr id="noResultsRow" hidden>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Nenhuma atribuição corresponde à pesquisa.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
