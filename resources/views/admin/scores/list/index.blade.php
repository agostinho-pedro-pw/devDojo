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

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Notas</h1>
                        <p class="text-muted mb-0">Lançar e corrigir notas por atribuição e trimestre.</p>
                    </div>
                    <a href="{{ $registrations->isNotEmpty() ? '#scores-table' : '#scores-filter' }}"
                        class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Lançar notas
                    </a>
                </div>

                <div class="dashboard-card mb-3" id="scores-filter">
                    <div class="dashboard-card-body">
                        <form action="{{ route('scores.index') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-lg-8">
                                <label for="teaching_assignment_id" class="form-label">Atribuição</label>
                                <select name="teaching_assignment_id" id="teaching_assignment_id"
                                    class="form-select" required>
                                    <option value="">Selecione uma atribuição...</option>
                                    @foreach ($teachingAssignments as $teachingAssignment)
                                        <option value="{{ $teachingAssignment->id }}"
                                            @selected($assignmentId === (string) $teachingAssignment->id)>
                                            {{ $teachingAssignment->schoolClass->classLevel?->classLevelName }}
                                            {{ $teachingAssignment->schoolClass->className }} |
                                            {{ $teachingAssignment->subject->name }} |
                                            {{ $teachingAssignment->professor->fullName }} |
                                            {{ $teachingAssignment->academicYear->designation }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2">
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
                            <div class="col-lg-2">
                                <button type="submit" class="btn btn-primary w-100">Pesquisar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dashboard-card admin-entity-list-container" id="scores-table">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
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
                                                placeholder="0 a 20">
                                        </td>
                                        <td>
                                            <input form="score-form-{{ $registration->id }}" type="number" name="p2"
                                                min="0" max="20" step="0.01" class="form-control"
                                                value="{{ (string) $oldRegistrationId === (string) $registration->id ? old('p2', $score?->p2) : $score?->p2 }}"
                                                placeholder="0 a 20">
                                        </td>
                                        <td>
                                            <input form="score-form-{{ $registration->id }}" type="number" name="mac"
                                                min="0" max="20" step="0.01" class="form-control"
                                                value="{{ (string) $oldRegistrationId === (string) $registration->id ? old('mac', $score?->mac) : $score?->mac }}"
                                                placeholder="0 a 20">
                                        </td>
                                        <td>
                                            @if ($score)
                                                @php($average = $score->trimesterAverage())
                                                <span class="{{ $average === null ? 'text-muted' : ($average >= 10 ? 'text-success' : 'text-danger') }} fw-bold">
                                                    {{ $average === null ? 'NNL' : number_format($average, 2, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-danger fw-bold">0,00</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap">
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
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Selecione uma atribuição e um trimestre para lançar ou consultar notas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $registrations->links('admin.partials.pagination') }}
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
