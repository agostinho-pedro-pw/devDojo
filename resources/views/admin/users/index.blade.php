@extends('layouts._admin.main')

@section('title', 'Utilizadores - sgSchool')
@section('language', 'pt-PT')

@section('content')
<div class="sidebar-overlay" id="sidebarOverlay"></div>
@include('layouts._admin.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts._admin.header')
    <main class="dashboard-content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Utilizadores</h1>
                    <p class="text-muted mb-0">Gerir contas e níveis de acesso.</p>
                </div>
                <a href="{{ route('users.create') }}" class="btn btn-primary">Adicionar utilizador</a>
            </div>

            <div class="dashboard-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Nível de acesso</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ ucfirst($user->role) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-secondary">
                                            Ver
                                        </a>
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                            Editar
                                        </a>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Eliminar este utilizador?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Nenhum utilizador encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3">{{ $users->links() }}</div>
        </div>
    </main>
    @include('layouts._admin.footer')
</div>
@endsection
