@extends('layouts._admin.main')

@section('title', 'Detalhes da Atribuição - sgSchool')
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
                        <h1 class="h3 fw-bold mb-1">Detalhes da Atribuição</h1>
                        <p class="text-muted mb-0">Professor, disciplina, turma e ano letivo.</p>
                    </div>
                    <div>
                        <a href="{{ route('teachingAssignments.edit', $teachingAssignment) }}"
                            class="btn btn-primary">Editar</a>
                        <a href="{{ route('teachingAssignments.index') }}" class="btn btn-light">Voltar</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-3">Professor</dt>
                            <dd class="col-sm-9">{{ $teachingAssignment->professor->fullName }}</dd>
                            <dt class="col-sm-3">Disciplina</dt>
                            <dd class="col-sm-9">{{ $teachingAssignment->subject->name }}</dd>
                            <dt class="col-sm-3">Turma</dt>
                            <dd class="col-sm-9">{{ $teachingAssignment->schoolClass->className }}</dd>
                            <dt class="col-sm-3">Curso e classe</dt>
                            <dd class="col-sm-9">
                                {{ $teachingAssignment->schoolClass->course->courseName }}
                                — {{ $teachingAssignment->schoolClass->classLevel?->classLevelName ?? 'Sem classe' }}
                            </dd>
                            <dt class="col-sm-3">Ano letivo</dt>
                            <dd class="col-sm-9">{{ $teachingAssignment->academicYear->designation }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
