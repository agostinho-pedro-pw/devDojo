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
<<<<<<< HEAD
$genderOptions = ['Masculino' => 'Homem', 'Feminino' => 'Mulher'];
=======
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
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
                <p class="text-muted mb-0">Preencha os dados do estudante para a matrícula.</p>
            </div>

            @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="fw-semibold mb-1">Verifique os campos do formulário:</p>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            {{--
            <div class="dashboard-card">
                <div class="dashboard-card-body p-4">
                    <form action="{{ route('registrations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="studentIdToken" value="{{ $studentIdToken }}">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                            Dados do aluno
                        </h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label">Nome completo</label>
                                <input id="fullName" name="fullName" class="form-control"
                                    value="{{ old('fullName', $enrollment?->fullName) }}"
                                    placeholder="Digite o nome completo" required>
                            </div>

                            <div class="col-md-6">
                                <label for="studentId" class="form-label">Número de estudante</label>
                                <input id="studentId" name="studentId" class="form-control" value="{{ $studentId }}"
                                    readonly placeholder="AL-XXX26">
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
                                        name="gender" value="{{ $value }}" @checked(old('gender', $enrollment?->gender)
                                    === $value)
                                    >
                                    <label class="form-check-label" for="gender{{ $loop->index }}">
                                        {{ $label }}
                                    </label>
                                </div>
                                @endforeach
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Telefone</label>
                                <input type="tel" id="phone" name="phone" class="form-control"
                                    value="{{ old('phone', $enrollment?->phone) }}"
                                    placeholder="Digite o número de telefone">
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    value="{{ old('email', $enrollment?->email) }}" placeholder="exemplo@sgschool.com">
                            </div>
                        </div>--}}

<<<<<<< HEAD
=======
                        <form action="{{ route('registrations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="enrollment" value="{{ $enrollment->id }}">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                            Dados do candidato
                        </h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label">Nome completo</label>
                                <input id="fullName" class="form-control" value="{{ $enrollment->fullName }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                <input id="dateOfBirth" class="form-control"
                                    value="{{ $enrollment->dateOfBirth?->format('d/m/Y') }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="idCard" class="form-label">BI</label>
                                <input id="idCard" class="form-control" value="{{ $enrollment->idCard }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="gender" class="form-label">Género</label>
                                <input id="gender" class="form-control" value="{{ $enrollment->gender }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="course" class="form-label">Curso</label>
                                <input id="course" class="form-control"
                                    value="{{ $enrollment->course?->courseName }}" readonly>
                            </div>
                        </div>

>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
                        <hr class="my-4">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-journal-text me-2" aria-hidden="true"></i>
                            Dados da matrícula
                        </h2>

                        <div class="row g-3">
                            <div class="col-md-6">
<<<<<<< HEAD
                                <label for="course" class="form-label">Curso</label>
                                <select id="course" name="courseId" class="form-select">
                                    <option value="">Selecione um curso</option>
                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('courseId', $selectedCourseId ?? ''
                                        )==$course->id)
                                        >
                                        {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="schoolClass" class="form-label">Turma</label>
                                <select id="schoolClass" name="schoolClassId" class="form-select">
=======
                                <label for="schoolClass" class="form-label">Turma</label>
                                <select id="schoolClass" name="schoolClassId" class="form-select" required>
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
                                    <option value="">Selecione uma turma</option>
                                    @foreach ($schoolClasses as $schoolClass)
                                    <option value="{{ $schoolClass->id }}" @selected(old('schoolClassId', ''
                                        )==$schoolClass->id)
                                        >
                                        {{ $schoolClass->className }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="academicYear" class="form-label">Ano letivo</label>
<<<<<<< HEAD
                                <select id="academicYear" name="academicYearId" class="form-select">
=======
                                <select id="academicYear" name="academicYearId" class="form-select" required>
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
                                    <option value="">Selecione um ano letivo</option>
                                    @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected(old('academicYearId', ''
                                        )==$academicYear->id)
                                        >
                                        {{ $academicYear->designation }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label d-block">Turno</label>
                                @foreach ($shiftOptions as $value => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="period{{ $loop->index }}"
<<<<<<< HEAD
                                        name="period" value="{{ $value }}" @checked(old('period', '' )===$value)>
=======
                                        name="period" value="{{ $value }}" required
                                        @checked(old('period', '' )===$value)>
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
                                    <label class="form-check-label" for="period{{ $loop->index }}">
                                        {{ $label }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                Criar matrícula
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</div>
@endsection