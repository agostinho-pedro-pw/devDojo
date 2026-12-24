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
                        <p class="text-muted mb-0">Identificação, contactos e observações.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('professors.index') }}" class="btn btn-light">
                            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Voltar
                        </a>
                        <a href="{{ route('professors.edit', $professor) }}" class="btn btn-primary">
                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
                        </a>
                        <form action="{{ route('professors.destroy', $professor) }}" method="POST"
                            onsubmit="return confirm('Eliminar este professor?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash me-1" aria-hidden="true"></i>Eliminar
                            </button>
                        </form>
                    </div>
                </div>

                <div class="dashboard-row">
                    <div class="dashboard-grid grid-cols-1">
                        <div class="dashboard-card">
                            <div class="dashboard-card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-auto text-center text-md-start mb-3 mb-md-0 pe-md-3">
                                        <img src="{{ $professor->photoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($professor->photoPath) : 'https://ui-avatars.com/api/?name=' . urlencode($professor->fullName) . '&background=6366f1&color=fff&size=120' }}"
                                            alt="{{ $professor->fullName }}" class="rounded-circle" width="120"
                                            height="120" loading="lazy">
                                    </div>
                                    <div class="col-md ms-md-2">
                                        <h2 class="h4 mb-2">{{ $professor->fullName }}</h2>
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="badge bg-primary">
                                                <i class="bi bi-hash me-1" aria-hidden="true"></i>{{ $professor->employeeNumber }}
                                            </span>
                                            <span class="badge bg-info text-dark">{{ $professor->subject->name }}</span>
                                            <span class="badge {{ $professor->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $professor->status === 'active' ? 'Ativo' : 'Inativo' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-row">
                    <div class="dashboard-grid grid-cols-2">
                        <div class="dashboard-card h-100">
                            <div class="dashboard-card-body">
                                <h2 class="h5 mb-3">Identificação</h2>
                                <dl class="row mb-0">
                                    <dt class="col-sm-5 text-muted">Nome completo</dt>
                                    <dd class="col-sm-7">{{ $professor->fullName }}</dd>
                                    <dt class="col-sm-5 text-muted">Número de processo</dt>
                                    <dd class="col-sm-7">{{ $professor->employeeNumber }}</dd>
                                    <dt class="col-sm-5 text-muted">Disciplina</dt>
                                    <dd class="col-sm-7">{{ $professor->subject->name }}</dd>
                                    <dt class="col-sm-5 text-muted">Bilhete de identidade</dt>
                                    <dd class="col-sm-7 mb-0">{{ $professor->idCard }}</dd>
                                </dl>
                            </div>
                        </div>

                        <div class="dashboard-card h-100">
                            <div class="dashboard-card-body">
                                <h2 class="h5 mb-3">Contactos</h2>
                                <dl class="row mb-0">
                                    <dt class="col-sm-4 text-muted">Telefone</dt>
                                    <dd class="col-sm-8">{{ $professor->phone ?: '—' }}</dd>
                                    <dt class="col-sm-4 text-muted">Email</dt>
                                    <dd class="col-sm-8">{{ $professor->email ?: '—' }}</dd>
                                    <dt class="col-sm-4 text-muted">Morada</dt>
                                    <dd class="col-sm-8 mb-0">{{ $professor->address ?: '—' }}</dd>
                                </dl>
                            </div>
                        </div>

                        <div class="dashboard-card h-100">
                            <div class="dashboard-card-body">
                                <h2 class="h5 mb-3">Estado</h2>
                                <span class="badge {{ $professor->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $professor->status === 'active' ? 'Ativo' : 'Inativo' }}
                                </span>
                            </div>
                        </div>

                        <div class="dashboard-card h-100">
                            <div class="dashboard-card-body">
                                <h2 class="h5 mb-3">Observações</h2>
                                <p class="mb-0" style="white-space: pre-line;">{{ $professor->observation ?: 'Sem observações.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
