@extends('layouts._admin.main')

@section('title', 'Professores - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

    <style>
        .professor-card[hidden] {
            display: none !important;
        }
    </style>
@endsection

@section('content')
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                <div class="dashboard-row">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h1 class="h3 fw-bold mb-0">Professores</h1>
                                <span class="badge bg-primary-subtle text-primary">{{ $professors->count() }}</span>
                            </div>
                            <p class="text-muted mb-0">Gerir os professores da instituição.</p>
                        </div>

                        <a href="{{ route('professors.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>
                            Adicionar Professor
                        </a>
                    </div>
                </div>

                <div class="dashboard-card mb-3">
                    <div class="dashboard-grid grid-cols-4 mb-3">
                        <div>
                            <label for="professorSearch" class="form-label small">Pesquisa</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                </span>
                                <input type="search" id="professorSearch" class="form-control"
                                    placeholder="Pesquisar professores..." aria-label="Pesquisar professores"
                                    @disabled($professors->isEmpty())>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($professors->isEmpty())
                    <div class="dashboard-card text-center text-muted py-4">
                        Nenhum professor registado
                    </div>
                @else
                    <div class="dashboard-row">
                        <div class="dashboard-grid grid-cols-4" id="professorGrid">
                            @foreach ($professors as $professor)
                                <div class="dashboard-card h-100 professor-card" data-professor-card
                                    data-search="{{ $professor->fullName }} {{ $professor->employeeNumber }} {{ $professor->phone }}">
                                    <div class="dashboard-card-body text-center">
                                        <img src="{{ $professor->photoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($professor->photoPath) : 'https://ui-avatars.com/api/?name=' . urlencode($professor->fullName) . '&background=6366f1&color=fff&size=100' }}"
                                            alt="{{ $professor->fullName }}" class="rounded-circle mb-3" width="100"
                                            height="100" loading="lazy" style="object-fit: cover;">
                                        <h5 class="mb-1">{{ $professor->fullName }}</h5>
                                        <p class="text-muted mb-2">N.º {{ $professor->employeeNumber }}</p>
                                        <p class="text-muted small mb-2">
                                            <strong>Telefone:</strong> {{ $professor->phone ?: '—' }}
                                        </p>
                                        <p class="mb-3">
                                            <span class="badge {{ $professor->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $professor->status === 'active' ? 'Ativo' : 'Inativo' }}
                                            </span>
                                        </p>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="{{ route('professors.show', $professor) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1" aria-hidden="true"></i>Ver
                                            </a>
                                            <a href="{{ route('professors.edit', $professor) }}"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div id="professorNoResults" class="dashboard-card text-center text-muted py-4" hidden>
                        Nenhum professor encontrado.
                    </div>
                @endif
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>

    <script>
        const professorSearch = document.getElementById('professorSearch');
        const professorCards = document.querySelectorAll('[data-professor-card]');
        const professorNoResults = document.getElementById('professorNoResults');

        if (professorSearch && professorNoResults) {
            // Filtra cartões por nome, número de funcionário e telefone.
            professorSearch.addEventListener('input', function () {
                const searchText = this.value.trim().toLowerCase();
                let visibleCards = 0;

                professorCards.forEach(function (card) {
                    const matches = card.dataset.search.toLowerCase().includes(searchText);
                    card.hidden = !matches;

                    if (matches) {
                        visibleCards++;
                    }
                });

                professorNoResults.hidden = visibleCards > 0;
            });
        }
    </script>
@endsection
