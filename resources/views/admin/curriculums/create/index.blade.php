@extends('layouts._admin.main')

@section('title', 'Adicionar ao Plano Curricular - sgSchool')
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
                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Adicionar ao Plano Curricular</h1>
                    <p class="text-muted mb-0">Escolha um curso, uma classe e uma ou mais disciplinas.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <form action="{{ route('curriculums.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="course_id" class="form-label">Curso</label>
                                    <select name="course_id" id="course_id" class="form-select" required>
                                        <option value="">Selecione...</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}"
                                                @selected((string) old('course_id', $courseId) === (string) $course->id)>
                                                {{ $course->courseName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="class_level_id" class="form-label">Classe</label>
                                    <select name="class_level_id" id="class_level_id" class="form-select" required>
                                        <option value="">Selecione...</option>
                                        @foreach ($classLevels as $classLevel)
                                            <option value="{{ $classLevel->classLevelId }}"
                                                @selected((string) old('class_level_id', $classLevelId) === (string) $classLevel->classLevelId)>
                                                {{ $classLevel->classLevelName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <span class="form-label d-block">Disciplinas</span>
                                    <div class="row g-2">
                                        @forelse ($subjects as $subject)
                                            <div class="col-sm-6 col-lg-4">
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="subject_ids[]"
                                                        value="{{ $subject->id }}"
                                                        @checked(in_array((string) $subject->id, array_map('strval', old('subject_ids', [])), true))>
                                                    <span class="form-check-label">{{ $subject->name }}</span>
                                                </label>
                                            </div>
                                        @empty
                                            <p class="text-muted">Não existem disciplinas registadas.</p>
                                        @endforelse
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>Guardar plano
                                    </button>
                                    <a href="{{ route('curriculums.index') }}" class="btn btn-light">Cancelar</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
