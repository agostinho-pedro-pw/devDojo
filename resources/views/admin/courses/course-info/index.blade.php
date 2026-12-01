@extends('layouts.main')

@section('title', 'Detalhes do Curso - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<style>
    .dashboard-content {
        padding: 24px;
    }

    .dashboard-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a;
    }

    .dashboard-card-header {
        border-bottom: 1px solid #e5e7eb;
    }

    @media (max-width: 575.98px) {
        .dashboard-content {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')
<a href="#main-content" class="visually-hidden-focusable">
    Saltar para o conteúdo principal
</a>

<div class="search-backdrop" id="searchBackdrop"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

@include('layouts.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Detalhes do Curso</h1>
                    <p class="text-muted mb-0">
                        Código do curso: {{ $course->courseCode }}
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>
                        Editar Curso
                    </a>

                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                        Voltar à Lista
                    </a>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-header py-4 px-4">
                    <h2 class="h5 mb-0">{{ $course->courseName }}</h2>
                </div>

                <div class="dashboard-card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Codigo do curso</span>
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $course->courseCode }}
                            </span>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Nome do Curso</span>
                            <span class="fw-semibold">{{ $course->courseName }}</span>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Departamento</span>
                            <span class="fw-semibold">
                                {{ $course->department?->department_name ?? 'Sem departamento associado' }}
                            </span>
                        </div>

                        <div class="col-12">
                            <span class="small text-muted d-block">Descrição do Curso</span>
                            <span>{{ $course->courseDescription ?: 'Sem descrição disponível.' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</div>
@endsection