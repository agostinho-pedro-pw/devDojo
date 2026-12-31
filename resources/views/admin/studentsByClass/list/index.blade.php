@extends('layouts._admin.main')

@section('title', 'Alunos por turma - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
    <style>
        @media print {
            .sidebar, .sidebar-overlay, .top-navbar, .dashboard-footer, .alert, .no-print {
                display: none !important;
            }

            .main-wrapper {
                margin-left: 0 !important;
            }

            .dashboard-content {
                padding: 0;
            }

            .dashboard-card {
                border: 0;
                box-shadow: none;
            }
        }
    </style>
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
                        <h1 class="h3 fw-bold mb-1">Alunos por turma</h1>
                        <p class="text-muted mb-0">Lista de matrículas por ano letivo e turma.</p>
                    </div>
                    <a href="{{ route('studentsByClass.pdf', request()->query()) }}" target="_blank" rel="noopener"
                        data-pdf-filters="{{ json_encode([
                            'academic_year_id' => '#academic_year_id',
                            'school_class_id' => '#school_class_id',
                        ]) }}"
                        class="btn btn-outline-secondary no-print {{ $registrations->isEmpty() ? 'disabled' : '' }}"
                        @if ($registrations->isEmpty()) aria-disabled="true" tabindex="-1" @endif>
                        <i class="bi bi-printer me-2" aria-hidden="true"></i>Imprimir lista
                    </a>
                </div>

                <div class="dashboard-card mb-3 no-print">
                    <div class="dashboard-card-body">
                        <form action="{{ route('studentsByClass.index') }}" method="GET"
                            class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label for="academic_year_id" class="form-label">Ano letivo</label>
                                <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                                    <option value="">Selecione um ano letivo...</option>
                                    @foreach ($academicYears as $academicYear)
                                        <option value="{{ $academicYear->id }}"
                                            @selected($academicYearId === (string) $academicYear->id)>
                                            {{ $academicYear->designation }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="school_class_id" class="form-label">Turma</label>
                                <select name="school_class_id" id="school_class_id" class="form-select">
                                    <option value="">Selecione uma turma...</option>
                                    @foreach ($schoolClasses as $schoolClass)
                                        <option value="{{ $schoolClass->id }}"
                                            @selected($schoolClassId === (string) $schoolClass->id)>
                                            {{ $schoolClass->className }} —
                                            {{ $schoolClass->course?->courseName }} —
                                            {{ \App\Models\Registration::SHIFTS[$schoolClass->period] ?? $schoolClass->period }} —
                                            {{ $schoolClass->available_vacancies }} vagas
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">Pesquisar</button>
                            </div>
                        </form>
                    </div>
                </div>

                @if ($selectedSchoolClass)
                    <div class="mb-3">
                        <h2 class="h5 mb-0">
                            {{ $selectedSchoolClass->classLevel?->classLevelName }}
                            {{ $selectedSchoolClass->className }}
                        </h2>
                        <p class="text-muted mb-0">
                            {{ $selectedSchoolClass->course?->courseName }} —
                            {{ \App\Models\Registration::SHIFTS[$selectedSchoolClass->period] ?? $selectedSchoolClass->period }} —
                            {{ $selectedSchoolClass->available_vacancies }} vagas disponíveis
                        </p>
                    </div>
                @endif

                <div class="dashboard-card admin-entity-list-container">
                    <div class="table-responsive">
                        <table class="table admin-table table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">N.º chamada</th>
                                    <th scope="col">Foto</th>
                                    <th scope="col">N.º estudante</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Género</th>
                                    @if (auth()->user()->role !== 'professor')
                                        <th scope="col">Telefone do encarregado</th>
                                        <th scope="col" class="text-center no-print">Ações</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($registrations as $registration)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($registration->photoPath)
                                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($registration->photoPath) }}"
                                                    alt="Foto de {{ $registration->fullName }}" width="42" height="42"
                                                    class="rounded-circle object-fit-cover">
                                            @else
                                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light"
                                                    style="width: 42px; height: 42px">
                                                    <i class="bi bi-person text-muted" aria-hidden="true"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $registration->studentId }}</td>
                                        <td>{{ $registration->fullName }}</td>
                                        <td>{{ $registration->gender ?? '—' }}</td>
                                        @if (auth()->user()->role !== 'professor')
                                            <td>{{ $registration->guardianPhone ?? '—' }}</td>
                                            <td class="text-center no-print">
                                                <x-admin.action-menu>
                                                    <li>
                                                        <a class="dropdown-item item-view"
                                                            href="{{ route('registrations.show', $registration) }}">
                                                            <i class="bi bi-eye me-2" aria-hidden="true"></i>Detalhes
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item item-view"
                                                            href="{{ route('registrations.reportCard', [
                                                                'registration' => $registration,
                                                                'academic_year_id' => $academicYearId,
                                                            ]) }}">
                                                            <i class="bi bi-journal-text me-2" aria-hidden="true"></i>Boletim
                                                        </a>
                                                    </li>
                                                </x-admin.action-menu>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'professor' ? 5 : 7 }}"
                                            class="text-center text-muted py-4">
                                            @if ($selectedSchoolClass)
                                                Nenhum aluno encontrado nesta turma.
                                            @elseif ($classIsUnavailable)
                                                Esta turma não corresponde aos filtros selecionados.
                                            @else
                                                Selecione o ano letivo e a turma para ver os alunos.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
    @include('pdf.search-link-script')
@endsection
