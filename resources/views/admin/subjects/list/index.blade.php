@extends('layouts._admin.main')

@section('title', 'Disciplinas - sgSchool')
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
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Disciplinas</h1>
                        <p class="text-muted mb-0">Gerir as disciplinas da instituição.</p>
                    </div>
                    <a href="{{ route('subjects.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Adicionar Disciplina
                    </a>
                </div>

                <div class="dashboard-card mb-3">
                    <div class="dashboard-card-body">
                        <form action="{{ route('subjects.index') }}" method="GET" class="row g-2">
                            <div class="col-md-8">
                                <label for="search" class="form-label">Pesquisa</label>
                                <input type="search" id="search" name="search" class="form-control"
                                    value="{{ $search }}" placeholder="Pesquisar por nome ou código">
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-outline-primary">Pesquisar</button>
                                @if ($search !== '')
                                    <a href="{{ route('subjects.index') }}" class="btn btn-light">Limpar</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dashboard-card admin-entity-list-container">
                    <div class="table-responsive">
                        <table class="table admin-table table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Código</th>
                                    <th scope="col" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($subjects as $subject)
                                    <tr>
                                        <td>{{ $subject->name }}</td>
                                        <td>{{ $subject->code }}</td>
                                        <td class="text-center text-nowrap">
                                            <x-admin.action-menu>
                                                <li>
                                                    <a class="dropdown-item item-view"
                                                        href="{{ route('subjects.show', $subject) }}">
                                                        <i class="bi bi-eye me-2" aria-hidden="true"></i>Detalhes
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item item-edit"
                                                        href="{{ route('subjects.edit', $subject) }}">
                                                        <i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('subjects.destroy', $subject) }}" method="POST"
                                                        onsubmit="return confirm('Eliminar esta disciplina?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item item-delete text-danger">
                                                            <i class="bi bi-trash me-2" aria-hidden="true"></i>Eliminar
                                                        </button>
                                                    </form>
                                                </li>
                                            </x-admin.action-menu>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Nenhuma disciplina encontrada.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="dashboard-card-body">
                        {{ $subjects->links('admin.partials.pagination') }}
                    </div>
                </div>
            </div>
        </main>
        @include('layouts._admin.footer')
    </div>
@endsection
