@extends('layouts.main')

@section('title', 'Editar matrícula - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<style>
    .dashboard-content {
        padding: 24px;
    }

    #registrationEditForm .form-label,
    #registrationEditForm legend.form-label {
        font-size: 1.05rem;
        font-weight: 400;
    }

    #registrationEditForm .form-control,
    #registrationEditForm .form-select {
        min-height: 44px;
    }

    #registrationEditForm .section-title {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 1.25rem;
        font-size: 1.1rem;
        font-weight: 600;
    }

    #registrationEditForm .section-title i {
        color: var(--bs-primary);
    }

    #registrationEditForm fieldset {
        margin: 0;
        padding: 0;
        border: 0;
    }

    @media (max-width: 575.98px) {
        .dashboard-content {
            padding: 16px;
        }

        #registrationEditForm .dashboard-card-body {
            padding: 1.25rem !important;
        }
    }
</style>
@endsection

@section('content')
<a href="#main-content" class="visually-hidden-focusable">
    Saltar para o conteúdo principal
</a>

<div class="search-backdrop" id="searchBackdrop"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

@include('layouts.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Editar matrícula</h1>
                <p class="text-muted mb-0">
                    Atualize os dados do aluno e da matrícula.
                </p>
            </div>

            @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
            @endif

            <div class="dashboard-card">
                <div class="dashboard-card-body p-4">
                    <form id="registrationEditForm" method="POST"
                        action="{{ route('registrations.update', $enrollment) }}">
                        @csrf
                        @method('PUT')

                        <section class="mb-4">
                            <h2 class="section-title">
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                                Dados do aluno
                            </h2>

                            <div class="row gx-4 gy-3">
                                <div class="col-md-6">
                                    <label for="fullName" class="form-label">Nome completo</label>
                                    <input type="text" id="fullName" name="fullName"
                                        class="form-control @error('fullName') is-invalid @enderror"
                                        value="{{ old('fullName', $enrollment->fullName) }}"
                                        placeholder="Digite o nome completo">
                                    @error('fullName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="dateOfBirth" class="form-label">
                                        Data de nascimento
                                    </label>
                                    <input type="date" id="dateOfBirth" name="dateOfBirth"
                                        class="form-control @error('dateOfBirth') is-invalid @enderror"
                                        value="{{ old('dateOfBirth', $enrollment->dateOfBirth?->format('Y-m-d')) }}">
                                    @error('dateOfBirth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Telefone</label>
                                    <input type="tel" id="phone" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone', $enrollment->phone) }}"
                                        placeholder="Digite o número de telefone" inputmode="tel">
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $enrollment->email) }}"
                                        placeholder="exemplo@sgschool.com">
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <fieldset>
                                        <legend class="form-label">Género</legend>

                                        @foreach (['Masculino', 'Feminino'] as $gender)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="gender-{{ $loop->index }}"
                                                name="gender" value="{{ $gender }}" @checked(old('gender',
                                                $enrollment->gender) === $gender)
                                            >
                                            <label class="form-check-label" for="gender-{{ $loop->index }}">
                                                {{ $gender }}
                                            </label>
                                        </div>
                                        @endforeach

                                        @error('gender')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </fieldset>
                                </div>
                            </div>
                        </section>

                        <hr class="my-4">

                        <section>
                            <h2 class="section-title">
                                <i class="bi bi-journal-text" aria-hidden="true"></i>
                                Dados da matrícula
                            </h2>

                            <div class="row gx-4 gy-3">
                                <div class="col-md-6">
                                    <label for="academicYearId" class="form-label">Ano letivo</label>
                                    <select id="academicYearId" name="academicYearId"
                                        class="form-select @error('academicYearId') is-invalid @enderror">
                                        <option value="">Selecione o ano letivo</option>
                                        @foreach ($academicYears as $academicYear)
                                        <option value="{{ $academicYear->id }}" @selected((string) old('academicYearId',
                                            $enrollment->academicYearId) === (string) $academicYear->id)
                                            >
                                            {{ $academicYear->start_date }} — {{ $academicYear->end_date }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('academicYearId')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="courseId" class="form-label">Curso</label>
                                    <select id="courseId" name="courseId"
                                        class="form-select @error('courseId') is-invalid @enderror">
                                        <option value="">Selecione o curso</option>
                                        @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" @selected((string) old('courseId',
                                            $enrollment->courseId) === (string) $course->id)
                                            >
                                            {{ $course->courseCode }} — {{ $course->courseName }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('courseId')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="schoolClassId" class="form-label">Classe/Turma</label>
                                    <select id="schoolClassId" name="schoolClassId"
                                        class="form-select @error('schoolClassId') is-invalid @enderror">
                                        <option value="">Selecione a turma</option>
                                        @foreach ($schoolClasses as $schoolClass)
                                        <option value="{{ $schoolClass->id }}" @selected((string) old('schoolClassId',
                                            $enrollment->schoolClassId) === (string) $schoolClass->id)
                                            >
                                            {{ $schoolClass->className }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('schoolClassId')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="roomId" class="form-label">Sala</label>
                                    <select id="roomId" name="roomId"
                                        class="form-select @error('roomId') is-invalid @enderror">
                                        <option value="">Selecione a sala</option>
                                        @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" @selected((string) old('roomId', $enrollment->
                                            roomId) === (string) $room->id)
                                            >
                                            {{ $room->designation }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('roomId')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="period" class="form-label">Período</label>
                                    <input type="text" id="period" name="period"
                                        class="form-control @error('period') is-invalid @enderror"
                                        value="{{ old('period', $enrollment->period) }}"
                                        placeholder="Indique o período">
                                    @error('period')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        <div class="mt-4 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                                Guardar alterações
                            </button>

                            <a href="{{ route('all-students') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                                Voltar à lista
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</div>
@endsection