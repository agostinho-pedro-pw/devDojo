@extends('layouts._admin.main')

@section('title', 'Detalhes do Professor - sgSchool')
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
                        <h1 class="h3 fw-bold mb-1">Detalhes do Professor</h1>
                        <p class="text-muted mb-0">Informação completa do professor.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('professors.edit', $professor) }}" class="btn btn-primary">Editar</a>
                        <a href="{{ route('professors.index') }}" class="btn btn-light">Voltar à lista</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <div class="row g-4">
                            <div class="col-12">
                                @if ($professor->photoPath)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($professor->photoPath) }}"
                                        alt="Foto de {{ $professor->fullName }}" class="rounded border"
                                        width="100" height="120" style="object-fit: cover;">
                                @else
                                    <span class="text-muted">Sem fotografia</span>
                                @endif
                            </div>
                            <div class="col-md-6"><span class="small text-muted d-block">Nome completo</span>{{ $professor->fullName }}</div>
                            <div class="col-md-6"><span class="small text-muted d-block">Número de funcionário</span>{{ $professor->employeeNumber }}</div>
                            <div class="col-md-6"><span class="small text-muted d-block">Bilhete de identidade</span>{{ $professor->idCard }}</div>
                            <div class="col-md-6"><span class="small text-muted d-block">Telefone</span>{{ $professor->phone ?? '—' }}</div>
                            <div class="col-md-6"><span class="small text-muted d-block">Email</span>{{ $professor->email ?? '—' }}</div>
                            <div class="col-md-6"><span class="small text-muted d-block">Morada</span>{{ $professor->address ?? '—' }}</div>
                            <div class="col-md-6">
                                <span class="small text-muted d-block">Estado</span>
                                {{ $professor->status === 'active' ? 'Ativo' : 'Inativo' }}
                            </div>
                            <div class="col-12">
                                <span class="small text-muted d-block">Observações</span>
                                {{ $professor->observation ?: '—' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
