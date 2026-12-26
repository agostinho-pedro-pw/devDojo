@extends('layouts._admin.main')

@section('title', 'Adicionar Utilizador - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<style>
    .user-form-page .dashboard-content {
        padding: 24px;
    }

    .user-form-page .user-form-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a;
    }

    .user-form-page .user-form-card-body {
        padding: 24px;
    }

    .user-form-page .form-label {
        margin-bottom: .5rem;
        font-weight: 500;
    }

    .user-form-page .form-control,
    .user-form-page .form-select {
        min-height: 44px;
        border-radius: 6px;
    }

    @media (max-width: 575.98px) {
        .user-form-page .dashboard-content {
            padding: 16px;
        }

        .user-form-page .user-form-card-body {
            padding: 18px;
        }
    }
</style>
@endsection

@section('content')
<div class="user-form-page">
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')

        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Adicionar Utilizador</h1>
                        <p class="text-muted mb-0">Registar um novo utilizador no sistema</p>
                    </div>

                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                        Voltar
                    </a>
                </div>

                <div class="alert alert-info" role="status">
                    Palavra-passe inicial: <strong>{{ $initialPassword }}</strong>
                </div>

                @include('admin.users._form', [
                    'action' => route('users.store'),
                    'user' => null,
                    'roles' => $roles,
                ])
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
</div>
@endsection
