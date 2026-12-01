@extends('layouts.main')

@section('title', 'Editar Classe Escolar - sgSchool')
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
        padding: 0
    }

    body {
        background: #f5f7fa;
        font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif
    }

    .sidebar {
        z-index: 1040;
        background: #1f2937;
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0
    }

    .main-wrapper {
        min-height: 100vh;
        margin-left: 260px;
        transition: margin-left .3s
    }

    .top-navbar {
        background: #fff;
        height: 60px;
        padding: 0 1rem;
        box-shadow: 0 1px 3px #0000001a
    }

    .dashboard-content {
        padding: 24px
    }

    .dashboard-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a
    }

    .dashboard-card-body {
        padding: 24px
    }
</style>
@endsection

@section('content')
<a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
@include('layouts.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Editar Classe Escolar</h1>
                <p class="text-muted mb-0">Atualize os dados da classe escolar.</p>
            </div>
            {{-- Alerta com Bootstrap --}}
            @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="dashboard-card">
                <div class="dashboard-card-body">
                    <form action="{{ route('schoolClasses.update', $schoolClass) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="className" class="form-label">Nome da Classe <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="className" name="className"
                                    value="{{ old('className', $schoolClass->className) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="class_level_id" class="form-label">Classe</label>
                                <select class="form-select" id="class_level_id" name="class_level_id">
                                    <option value="">Selecione uma classe</option>
                                    @foreach ($classLevels as $classLevel)
                                    <option value="{{ $classLevel->classLevelId }}"
                                        @selected(old('class_level_id', $schoolClass->class_level_id)==$classLevel->classLevelId)
                                        >
                                        {{ $classLevel->classLevelName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="course_id" class="form-label">Curso <span class="text-danger">*</span></label>
                                <select class="form-select" id="course_id" name="course_id" required>
                                    <option value="" disabled @selected(!old('course_id', $schoolClass->course_id))>
                                        Selecione o curso
                                    </option>
                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('course_id', $schoolClass->course_id)==$course->id)
                                        >
                                        {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <span class="form-label d-block">Período <span class="text-danger">*</span></span>
                                @foreach (['manhã', 'tarde', 'noite'] as $period)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="period{{ $loop->index }}"
                                        name="period" value="{{ $period }}" @checked(old('period',
                                        $schoolClass->period) === $period) required>
                                    <label class="form-check-label" for="period{{ $loop->index }}">{{ ucfirst($period)
                                        }}</label>
                                </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <label for="room_id" class="form-label">Sala</label>
                                <select class="form-select" id="room_id" name="room_id">
                                    <option value="">Selecione uma sala</option>
                                    {{-- As salas são obtidas a partir da entidade Sala --}}
                                    @foreach ($rooms as $room)
                                    <option value="{{ $room->room_id }}"
                                        @selected(old('room_id', $schoolClass->room_id)==$room->room_id)>
                                        {{ $room->designation }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Atualizar Classe</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    {{--Rodapé--}}
    @include('layouts.footer')
</div>
@endsection