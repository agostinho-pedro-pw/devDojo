@extends('layouts._admin.main')

@section('title', 'Detalhes da Turma - sgSchool')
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

@include('layouts._admin.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts._admin.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1 text-gray-800">Detalhes da Turma</h1>
                    <p class="text-muted mb-0">Informações completas da turma.</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('schoolClasses.edit', $schoolClass) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>
                        Editar Turma
                    </a>

                    <a href="{{ route('schoolClasses.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                        Voltar à Lista
                    </a>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-header py-4 px-4">
                    <h2 class="h5 mb-0">
                        {{ $schoolClass->className ?? 'Detalhes da turma' }}
                    </h2>
                </div>

                <div class="p-4">
                    <div class="row g-4">
                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Sigla da Turma</span>
                            <span class="badge bg-primary-subtle text-primary">
                                {{$schoolClass->className }}
                            </span>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Classe</span>
                            <span class="fw-semibold">
                                {{ $schoolClass->classLevel?->classLevelName ?? 'Sem classe associada' }}
                            </span>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Curso</span>
                            <span class="fw-semibold">
                                {{ $schoolClass->course?->courseName ?? 'Sem curso associado' }}
                            </span>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Período</span>
                            <span class="fw-semibold">
                                {{ $schoolClass->period ? ucfirst($schoolClass->period) : 'Sem período associado' }}
                            </span>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <span class="small text-muted d-block">Sala</span>
                            <span class="fw-semibold">
                                {{ $schoolClass->room?->designation ?? 'Sem sala associada' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('layouts._admin.footer')
</div>
@endsection