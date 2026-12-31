@extends('layouts._admin.main')

@section('title', 'Editar Turma - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<style>
    .class-form-page .dashboard-content {
        padding: 24px;
    }

    .class-form-page .class-form-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a;
    }

    .class-form-page .class-form-card-body {
        padding: 24px;
    }

    .class-form-page .class-form-card .form-label {
        margin-bottom: .5rem;
        font-weight: 500;
    }

    .class-form-page .class-form-card .form-control,
    .class-form-page .class-form-card .form-select {
        min-height: 44px;
        border-radius: 6px;
    }

    @media (max-width: 575.98px) {
        .class-form-page .dashboard-content {
            padding: 16px;
        }

        .class-form-page .class-form-card-body {
            padding: 18px;
        }
    }
</style>
@endsection

@section('content')
@php
$periods = ['manha' => 'Manhã', 'tarde' => 'Tarde', 'noite' => 'Noite'];
$selectedPeriod = old('period', $schoolClass->period);
$selectedPeriod = $selectedPeriod === 'manhã' ? 'manha' : $selectedPeriod;
@endphp

<div class="class-form-page">
    <a href="#main-content" class="visually-hidden-focusable">
        Saltar para o conteúdo principal
    </a>

    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')

        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Editar Turma</h1>
                    <p class="text-muted mb-0">Atualize os dados da turma.</p>
                </div>

                @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="class-form-card">
                    <div class="class-form-card-body">
                        <form action="{{ route('schoolClasses.update', $schoolClass) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="class_level_id" class="form-label">Classe</label>
                                    <select class="form-select @error('class_level_id') is-invalid @enderror"
                                        name="class_level_id" id="class_level_id" required>
                                        <option value="">Selecione uma classe</option>
                                        @foreach ($classLevels as $classLevel)
                                        <option value="{{ $classLevel->classLevelId }}" @selected((string)
                                            old('class_level_id', $schoolClass->class_level_id) ===
                                            (string) $classLevel->classLevelId)>
                                            {{ $classLevel->classLevelName }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('class_level_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="course_id" class="form-label">Curso</label>
                                    <select class="form-select @error('course_id') is-invalid @enderror"
                                        name="course_id" id="course_id" required>
                                        <option value="" disabled @selected(!old('course_id', $schoolClass->course_id))>
                                            Selecione o curso
                                        </option>
                                        @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" @selected((string) old('course_id',
                                            $schoolClass->course_id) === (string) $course->id)>
                                            {{ $course->courseName }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="academic_year_id" class="form-label">Ano lectivo</label>
                                    <select class="form-select @error('academic_year_id') is-invalid @enderror"
                                        name="academic_year_id" id="academic_year_id" required>
                                        <option value="">Selecione o ano lectivo</option>
                                        @foreach ($academicYears as $academicYear)
                                        <option value="{{ $academicYear->id }}" @selected((string)
                                            old('academic_year_id', $schoolClass->academic_year_id) ===
                                            (string) $academicYear->id)>
                                            {{ $academicYear->designation }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('academic_year_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="room_id" class="form-label">Sala</label>
                                    <select class="form-select @error('room_id') is-invalid @enderror" id="room_id"
                                        name="room_id">
                                        <option value="">Selecione uma sala</option>
                                        @foreach ($rooms as $room)
                                        <option value="{{ $room->room_id }}" @selected((string) old('room_id',
                                            $schoolClass->room_id) === (string) $room->room_id)>
                                            {{ $room->designation }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('room_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <span class="form-label d-block">Período</span>
                                    @foreach ($periods as $period => $label)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('period') is-invalid @enderror"
                                            type="radio" id="period{{ $loop->index }}" name="period"
                                            value="{{ $period }}"
                                            @checked($selectedPeriod === $period) required>
                                        <label class="form-check-label" for="period{{ $loop->index }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                    @endforeach
                                    @error('period')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="className" class="form-label">Nome da turma</label>
                                    <input type="text" class="form-control @error('className') is-invalid @enderror"
                                        name="className" id="className"
                                        value="{{ old('className', $schoolClass->className) }}"
                                        data-school-class-id="{{ $schoolClass->id }}" readonly>
                                    @error('className')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div id="classNameError" class="text-danger small mt-1" role="status"
                                        aria-live="polite"></div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                                        Guardar Alterações
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
</div>
@include('admin.schoolClasses._name-preview')
@endsection