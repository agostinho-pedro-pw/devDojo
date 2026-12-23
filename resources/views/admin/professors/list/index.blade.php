@extends('layouts._admin.main')

@section('title', 'Professores - sgSchool')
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
                        <h1 class="h3 fw-bold mb-1">Professores</h1>
                        <p class="text-muted mb-0">Gerir os professores da instituição.</p>
                    </div>
                    <a href="{{ route('professors.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Adicionar Professor
                    </a>
                </div>

                <div class="dashboard-card mb-3">
                    <div class="dashboard-card-body">
                        <form action="{{ route('professors.index') }}" method="GET" class="row g-2">
                            <div class="col-md-8">
                                <label for="search" class="form-label">Pesquisa</label>
                                <input type="search" id="search" name="search" class="form-control"
                                    value="{{ $search }}" placeholder="Pesquisar por nome ou número">
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-outline-primary">Pesquisar</button>
                                @if ($search !== '')
                                    <a href="{{ route('professors.index') }}" class="btn btn-light">Limpar</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Foto</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">N.º Funcionário</th>
                                    <th scope="col">Telefone</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($professors as $professor)
                                    <tr>
                                        <td>
                                            @if ($professor->photoPath)
                                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($professor->photoPath) }}"
                                                    alt="Foto de {{ $professor->fullName }}"
                                                    class="rounded" width="40" height="48" style="object-fit: cover;">
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>{{ $professor->fullName }}</td>
                                        <td>{{ $professor->employeeNumber }}</td>
                                        <td>{{ $professor->phone ?? '—' }}</td>
                                        <td>
                                            <span class="badge {{ $professor->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $professor->status === 'active' ? 'Ativo' : 'Inativo' }}
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <a href="{{ route('professors.show', $professor) }}"
                                                class="btn btn-sm btn-outline-primary" aria-label="Detalhes">Detalhes</a>
                                            <a href="{{ route('professors.edit', $professor) }}"
                                                class="btn btn-sm btn-outline-warning" aria-label="Editar">Editar</a>
                                            <form action="{{ route('professors.destroy', $professor) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Eliminar este professor?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    aria-label="Eliminar">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Nenhum professor encontrado.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="dashboard-card-body">
                        {{ $professors->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
