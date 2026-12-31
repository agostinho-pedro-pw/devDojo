@extends('layouts._admin.main')

@section('title', 'Detalhes do Plano Curricular - sgSchool')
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
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Detalhes do Plano Curricular</h1>
                        <p class="text-muted mb-0">Curso, classe e disciplinas definidas para este plano.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('curriculums.create', [
                            'course_id' => $curriculum->course_id,
                            'class_level_id' => $curriculum->class_level_id,
                        ]) }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Adicionar disciplina
                        </a>
                        <a href="{{ route('curriculums.index') }}" class="btn btn-light">Voltar</a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif

                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-3">Curso</dt>
                            <dd class="col-sm-9">{{ $curriculum->course->courseName }}</dd>
                            <dt class="col-sm-3">Classe</dt>
                            <dd class="col-sm-9">{{ $curriculum->classLevel->classLevelName }}</dd>
                        </dl>
                    </div>
                </div>

                <div class="dashboard-card mt-3">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Disciplina</th>
                                    <th scope="col" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($curriculums as $subjectCurriculum)
                                    <tr>
                                        <td>{{ $subjectCurriculum->subject->name }}</td>
                                        <td class="text-center text-nowrap">
                                            <x-admin.action-menu>
                                                <li>
                                                    <a class="dropdown-item item-edit"
                                                        href="{{ route('curriculums.edit', $subjectCurriculum) }}">
                                                        <i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form
                                                        action="{{ route('curriculums.destroySubject', $subjectCurriculum) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Remover esta disciplina do plano?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="dropdown-item item-delete text-danger">
                                                            <i class="bi bi-trash me-2" aria-hidden="true"></i>Remover
                                                        </button>
                                                    </form>
                                                </li>
                                            </x-admin.action-menu>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-4">
                                            Nenhuma disciplina definida para este plano.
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
@endsection
