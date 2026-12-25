@extends('layouts._admin.main')

@section('title', 'Utilizador - sgSchool')
@section('language', 'pt-PT')

@section('content')
<div class="sidebar-overlay" id="sidebarOverlay"></div>
@include('layouts._admin.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts._admin.header')
    <main class="dashboard-content">
        <div class="container-fluid">
            <h1 class="h3 fw-bold mb-4">Dados do utilizador</h1>
            <div class="dashboard-card dashboard-card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nome</dt>
                    <dd class="col-sm-9">{{ $user->name }}</dd>
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $user->username }}</dd>
                    <dt class="col-sm-3">Nível de acesso</dt>
                    <dd class="col-sm-9">{{ ucfirst($user->role) }}</dd>
                </dl>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary mt-3">Voltar</a>
                <a href="{{ route('users.edit', $user) }}" class="btn btn-primary mt-3">Editar</a>
            </div>
        </div>
    </main>
    @include('layouts._admin.footer')
</div>
@endsection
