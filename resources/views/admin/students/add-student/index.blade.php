@extends('layouts.main')

@section('title', 'Matrícula - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
@endsection

@section('content')
@php
$genderOptions = ['Masculino' => 'Homem', 'Feminino' => 'Mulher'];
$shiftOptions = ['manha' => 'Manhã', 'tarde' => 'Tarde', 'noite' => 'Noite'];
@endphp

<a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
<div class="search-backdrop" id="searchBackdrop"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
@include('layouts.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts.header')
    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            <div class="mb-4">
                <h1 class="h3 mb-1">Adicionar estudante</h1>
                <p class="text-muted mb-0">Preencha os dados do estudante e da matrícula.</p>
            </div>

            @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="fw-semibold mb-1">Verifique os campos do formulário:</p>
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
            @endif

            <div class="dashboard-card">
                <div class="dashboard-card-body p-4">
                    <form action="{{ route('registrations.store') }}" method="POST">
                        @csrf

                        <h2 class="h5 mb-3">Dados do estudante</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label">Nome completo</label>
                                <input id="fullName" name="fullName" class="form-control"
                                    value="{{ old('fullName', $enrollment?->fullName) }}"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label for="studentId" class="form-label">Número de estudante</label>
                                <input id="studentId" name="studentId" class="form-control"
                                    value="{{ old('studentId', '') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                    value="{{ old('dateOfBirth', $enrollment?->dateOfBirth?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block">Género</label>
                                @foreach ($genderOptions as $value => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="gender{{ $loop->index }}"
                                        name="gender" value="{{ $value }}" @checked(old('gender', $enrollment?->gender) === $value)>
                                    <label class="form-check-label" for="gender{{ $loop->index }}">{{ $label }}</label>
                                </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Telefone</label>
                                <input type="tel" id="phone" name="phone" class="form-control"
                                    value="{{ old('phone', $enrollment?->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="parentPhone" class="form-label">Telefone do encarregado</label>
                                <input type="tel" id="parentPhone" name="parentPhone" class="form-control"
                                    value="{{ old('parentPhone', '') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    value="{{ old('email', $enrollment?->email) }}">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h2 class="h5 mb-3">Dados da matrícula</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="department" class="form-label">Departamento</label>
                                <select id="department" name="departmentId" class="form-select">
                                    <option value="">Selecione um departamento</option>
                                    @foreach ($departments as $department)
                                    <option value="{{ $department->department_id }}"
                                        @selected(old('departmentId', $selectedDepartmentId ?? '') == $department->department_id)>{{
                                        $department->department_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="course" class="form-label">Curso</label>
                                <select id="course" name="courseId" class="form-select">
                                    <option value="">Selecione um curso</option>
                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        @selected(old('courseId', $selectedCourseId ?? '') == $course->id)>{{
                                        $course->courseName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="schoolClass" class="form-label">Turma</label>
                                <select id="schoolClass" name="schoolClassId" class="form-select">
                                    <option value="">Selecione uma turma</option>
                                    @foreach ($schoolClasses as $schoolClass)
                                    <option value="{{ $schoolClass->id }}"
                                        @selected(old('schoolClassId', '') == $schoolClass->id)>{{ $schoolClass->className }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="academicYear" class="form-label">Ano letivo</label>
                                <select id="academicYear" name="academicYearId" class="form-select">
                                    <option value="">Selecione um ano letivo</option>
                                    @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}"
                                        @selected(old('academicYearId', '') == $academicYear->id)>{{
                                        $academicYear->designation }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="room" class="form-label">Sala</label>
                                <select id="room" name="roomId" class="form-select">
                                    <option value="">Selecione uma sala</option>
                                    @foreach ($rooms as $room)
                                    <option value="{{ $room->room_id }}"
                                        @selected(old('roomId', '') == $room->room_id)>{{ $room->designation }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block">Turno</label>
                                @foreach ($shiftOptions as $value => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="period{{ $loop->index }}"
                                        name="period" value="{{ $value }}" @checked(old('period', '') === $value)>
                                    <label class="form-check-label" for="period{{ $loop->index }}">{{ $label }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Criar matrícula</button>
                            <a href="{{ route('all-students') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    @include('layouts.footer')
</div>
@endsection