{{-- Formulário para criar uma sala --}}
@extends('layouts._admin.main')

@section('title', 'Adicionar Sala - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #f5f7fa;
            font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif;
        }

        .sidebar {
            z-index: 1040;
            background: #1f2937;
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
        }

        .main-wrapper {
            min-height: 100vh;
            margin-left: 260px;
            transition: margin-left .3s;
        }

        .top-navbar {
            background: #fff;
            height: 60px;
            padding: 0 1rem;
            box-shadow: 0 1px 3px #0000001a;
        }

        .dashboard-content {
            padding: 24px;
        }

        .dashboard-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 1px 3px #0000001a;
        }

        .dashboard-card-body {
            padding: 24px;
        }
    </style>
@endsection

@section('content')
    <a href="#main-content" class="visually-hidden-focusable">
        Saltar para o conteúdo principal
    </a>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Barra lateral --}}
    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')

        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Adicionar Sala</h1>
                    <p class="text-muted mb-0">Criar uma nova sala.</p>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        {{-- Envia os dados para rooms.store (POST) --}}
                        <form action="{{ route('rooms.store') }}" method="POST">
                            @csrf

                            <div class="row g-3">
                                {{-- Designação da sala --}}
                                <div class="col-md-6">
                                    <label for="designation" class="form-label">
                                        Nome da Sala
                                    </label>
                                    <input type="text" class="form-control" id="designation" name="designation"
                                        value="{{ old('designation') }}" placeholder="Ex.: Sala-01">
                                </div>

                                {{-- Capacidade da sala --}}
                                <div class="col-md-6">
                                    <label for="capacity" class="form-label">
                                        Capacidade
                                    </label>
                                    <input type="number" class="form-control" id="capacity" name="capacity"
                                        value="{{ old('capacity') }}" placeholder="Ex.: 30">
                                </div>

                                {{-- Botão de envio --}}
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                                        Criar Sala
                                    </button>

                                    {{-- Botão para cancelar
                                <a href="{{ route('rooms.index') }}" class="btn btn-light">
                                    Cancelar
                                </a>
                                --}}
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
@endsection
