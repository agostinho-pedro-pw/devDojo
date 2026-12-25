@extends('layouts._admin.main')

@section('title', 'Editar utilizador - sgSchool')
@section('language', 'pt-PT')

@section('content')
<div class="sidebar-overlay" id="sidebarOverlay"></div>
@include('layouts._admin.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts._admin.header')
    <main class="dashboard-content">
        <div class="container-fluid">
            <h1 class="h3 fw-bold mb-1">Editar utilizador</h1>
            <p class="text-muted mb-4">Deixe a palavra-passe vazia para a manter.</p>
            @include('admin.users._form', [
                'action' => route('users.update', $user),
                'user' => $user,
                'roles' => $roles,
            ])
        </div>
    </main>
    @include('layouts._admin.footer')
</div>
@endsection
