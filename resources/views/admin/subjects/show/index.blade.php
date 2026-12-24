@extends('layouts._admin.main')

@section('title', 'Detalhes da Disciplina - sgSchool')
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

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Detalhes da Disciplina</h1>
                        <p class="text-muted mb-0">Informação da disciplina.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-primary">Editar</a>
                        <a href="{{ route('subjects.index') }}" class="btn btn-light">Voltar à lista</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-3">Nome</dt>
                            <dd class="col-sm-9">{{ $subject->name }}</dd>
                            <dt class="col-sm-3">Código</dt>
                            <dd class="col-sm-9">{{ $subject->code }}</dd>
                            <dt class="col-sm-3">Descrição</dt>
                            <dd class="col-sm-9 mb-0">{{ $subject->description ?: '—' }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
