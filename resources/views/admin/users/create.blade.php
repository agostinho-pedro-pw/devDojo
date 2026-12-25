@extends('layouts._admin.main')

@section('title', 'Adicionar utilizador - sgSchool')
@section('language', 'pt-PT')

@section('content')
<div class="sidebar-overlay" id="sidebarOverlay"></div>
@include('layouts._admin.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts._admin.header')
    <main class="dashboard-content">
        <div class="container-fluid">
            <h1 class="h3 fw-bold mb-1">Adicionar utilizador</h1>
            <p class="text-muted mb-4">A palavra-passe inicial é {{ $initialPassword }}.</p>
            @include('admin.users._form', [
                'action' => route('users.store'),
                'user' => null,
                'roles' => $roles,
            ])
        </div>
    </main>
    @include('layouts._admin.footer')
</div>
@endsection
