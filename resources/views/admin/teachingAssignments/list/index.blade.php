@extends('layouts._admin.main')

@section('title', 'Atribuições - sgSchool')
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
                        <h1 class="h3 fw-bold mb-1">Atribuições</h1>
                        <p class="text-muted mb-0">Professores por disciplina, turma e ano letivo.</p>
                    </div>
                    <a href="{{ route('teachingAssignments.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Adicionar Atribuição
                    </a>
                </div>

                <div class="dashboard-card mb-3">
                    <div class="dashboard-card-body">
                        <form action="{{ route('teachingAssignments.index') }}" method="GET"
                            class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label for="school_class_id" class="form-label">Turma</label>
                                <select name="school_class_id" id="school_class_id" class="form-select">
                                    <option value="">Todas as turmas</option>
                                    @foreach ($schoolClasses as $schoolClass)
                                        <option value="{{ $schoolClass->id }}"
                                            @selected($schoolClassId === (string) $schoolClass->id)>
                                            {{ $schoolClass->className }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="academic_year_id" class="form-label">Ano letivo</label>
                                <select name="academic_year_id" id="academic_year_id" class="form-select">
                                    <option value="">Todos os anos</option>
                                    @foreach ($academicYears as $academicYear)
                                        <option value="{{ $academicYear->id }}"
                                            @selected($academicYearId === (string) $academicYear->id)>
                                            {{ $academicYear->designation }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="search" class="form-label">Pesquisa</label>
                                <input type="search" name="search" id="search" class="form-control"
                                    value="{{ $search }}" placeholder="Pesquisar professor, disciplina ou turma">
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary">Pesquisar</button>
                                @if ($search !== '' || $schoolClassId !== '' || $academicYearId !== '')
                                    <a href="{{ route('teachingAssignments.index') }}" class="btn btn-light">Limpar</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dashboard-card admin-entity-list-container">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Professor</th>
                                    <th scope="col">Disciplina</th>
                                    <th scope="col">Turma</th>
                                    <th scope="col">Ano letivo</th>
                                    <th scope="col" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($teachingAssignments as $teachingAssignment)
                                    <tr>
                                        <td>{{ $teachingAssignment->professor->fullName }}</td>
                                        <td>{{ $teachingAssignment->subject->name }}</td>
                                        <td>{{ $teachingAssignment->schoolClass->className }}</td>
                                        <td>{{ $teachingAssignment->academicYear->designation }}</td>
                                        <td class="text-center text-nowrap">
                                            <x-admin.action-menu>
                                                <li>
                                                    <a class="dropdown-item item-view"
                                                        href="{{ route('teachingAssignments.show', $teachingAssignment) }}">
                                                        <i class="bi bi-eye me-2" aria-hidden="true"></i>Detalhes
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item item-edit"
                                                        href="{{ route('teachingAssignments.edit', $teachingAssignment) }}">
                                                        <i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form
                                                        action="{{ route('teachingAssignments.destroy', $teachingAssignment) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Eliminar esta atribuição?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="dropdown-item item-delete text-danger">
                                                            <i class="bi bi-trash me-2" aria-hidden="true"></i>Eliminar
                                                        </button>
                                                    </form>
                                                </li>
                                            </x-admin.action-menu>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Nenhuma atribuição encontrada para estes filtros.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="dashboard-card-body">
                        {{ $teachingAssignments->links('admin.partials.pagination') }}
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
