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
                <h1 class="h3 mb-1">Adicionar estudante</h1>
                <p class="text-muted mb-0">
                    Preencha os dados do estudante para a matrícula.
                </p>
            </div>

            @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="fw-semibold mb-1">
                    Verifique os campos do formulário:
                </p>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="dashboard-card">
                <div class="dashboard-card-body p-4">

                    <form action="{{ route('registrations.create') }}" method="GET" class="mb-4">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-6">
                                <label for="enrollmentSearchCode" class="form-label">Código da candidatura</label>
                                <input type="text" id="enrollmentSearchCode" name="enrollmentCode"
                                    class="form-control" maxlength="20" value="{{ request('enrollmentCode') }}"
                                    required>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Pesquisar</button>
                            </div>
                        </div>
                    </form>

                    @if ($enrollmentSearchMessage)
                    <div class="alert alert-info" role="status">
                        {{ $enrollmentSearchMessage }}
                    </div>
                    @endif

                    <form action="{{ route('registrations.store') }}" method="POST">

                        @csrf

                        <input type="hidden" name="studentIdToken" value="{{ $studentIdToken }}">

                        <section id="student-data" @unless ($enrollment) hidden @endunless>
                        {{-- MATRÍCULA ATRAVÉS DE CANDIDATURA --}}
                        @if ($enrollment)

                        <input type="hidden" name="enrollment" value="{{ $enrollment->id }}">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                            Dados do aluno
                        </h2>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Nome completo</label>
                                <input type="text" class="form-control"
                                    value="{{ old('fullName', $enrollment->fullName) }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Data de nascimento</label>
                                <input type="text" class="form-control"
                                    value="{{ old('dateOfBirth', $enrollment->dateOfBirth ? \Illuminate\Support\Carbon::parse($enrollment->dateOfBirth)->format('d/m/Y') : '') }}"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="idCard" class="form-label">Número do bilhete</label>
                                <input type="text" id="idCard" class="form-control" value="{{ $enrollment->idCard }}"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Género</label>
                                <input type="text" class="form-control" value="{{ old('gender', $enrollment->gender) }}"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Telefone</label>
                                <input type="text" class="form-control" value="{{ old('phone', $enrollment->phone) }}"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">E-mail</label>
                                <input type="text" class="form-control" value="{{ old('email', $enrollment->email) }}"
                                    readonly>
                            </div>

                        </div>

                        {{-- MATRÍCULA MANUAL --}}
                        @else

                        <h2 class="h5 mb-3">
                            <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                            Dados do aluno
                        </h2>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="fullName" class="form-label">
                                    Nome completo
                                </label>

                                <input type="text" id="fullName" name="fullName" class="form-control"
                                    value="{{ old('fullName') }}" placeholder="Digite o nome completo" required>
                            </div>

                            <div class="col-md-6">
                                <label for="dateOfBirth" class="form-label">
                                    Data de nascimento
                                </label>

                                <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                    value="{{ old('dateOfBirth') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="idCard" class="form-label">
                                    Número do bilhete
                                </label>

                                <input type="text" id="idCard" name="idCard" class="form-control"
                                    value="{{ old('idCard') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label d-block">
                                    Género
                                </label>

                                @foreach (\App\Models\Registration::GENDERS as $value => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="gender{{ $loop->index }}"
                                        name="gender" value="{{ $value }}" required @checked(old('gender')===$value)>

                                    <label class="form-check-label" for="gender{{ $loop->index }}">
                                        {{ $label }}
                                    </label>
                                </div>
                                @endforeach
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">
                                    Telefone
                                </label>

                                <input type="tel" id="phone" name="phone" class="form-control"
                                    value="{{ old('phone') }}" placeholder="Digite o número de telefone" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    E-mail
                                </label>

                                <input type="email" id="email" name="email" class="form-control"
                                    value="{{ old('email') }}" placeholder="exemplo@email.com" required>
                            </div>

                        </div>

                        @endif

                        <div class="row g-3 mt-0">

                            <div class="col-md-6">

                                @if ($enrollment)

                                @if ($enrollmentCourses->count() === 1)

                                <label class="form-label">
                                    Curso
                                </label>

                                <input type="text" class="form-control"
                                    value="{{ $enrollmentCourses->first()->courseName }}" readonly>

                                <input type="hidden" name="courseId" value="{{ $enrollmentCourses->first()->id }}">

                                @elseif ($enrollmentCourses->isNotEmpty())

                                <label for="enrollmentCourse" class="form-label">
                                    Curso
                                </label>

                                <select id="enrollmentCourse" name="courseId" class="form-select" required>
                                    <option value="">Selecione um curso</option>

                                    @foreach ($enrollmentCourses as $course)

                                    <option value="{{ $course->id }}" @selected((string) old('courseId')===(string)
                                        $course->id)>
                                        {{ $course->courseName }}
                                    </option>

                                    @endforeach

                                </select>

                                @else

                                <div class="alert alert-info mb-0" role="status">
                                    Esta candidatura não tem cursos associados. Não é possível criar uma matrícula sem
                                    um curso selecionado na inscrição.
                                </div>

                                @endif

                                @else

                                <label for="course" class="form-label">
                                    Curso
                                </label>

                                <select id="course" name="courseId" class="form-select" required>
                                    <option value="">Selecione um curso</option>

                                    @foreach ($courses as $course)

                                    <option value="{{ $course->id }}" @selected((string) old('courseId',
                                        $selectedCourseId)===(string) $course->id)>
                                        {{ $course->courseName }}
                                    </option>

                                    @endforeach

                                </select>

                                @endif

                            </div>

                        </div>

                        </section>

                        <hr class="my-4">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-journal-text me-2" aria-hidden="true"></i>
                            Dados da matrícula
                        </h2>

                        <div class="row g-3">

                            {{-- NÚMERO DE ESTUDANTE --}}
                            <div class="col-md-6">

                                <label for="studentId" class="form-label">
                                    Número de estudante
                                </label>

                                <input type="text" id="studentId" class="form-control" value="{{ $studentId }}"
                                    readonly>

                            </div>

                            {{-- TURMA --}}
                            <div class="col-md-6">

                                <label for="schoolClass" class="form-label">
                                    Turma
                                </label>

                                <select id="schoolClass" name="schoolClassId" class="form-select" required>
                                    <option value="">Selecione uma turma</option>

                                    @foreach ($schoolClasses as $schoolClass)

                                    <option value="{{ $schoolClass->id }}" @selected((string)
                                        old('schoolClassId')===(string) $schoolClass->id)
                                        >
                                        {{ $schoolClass->className }}
                                    </option>

                                    @endforeach

                                </select>

                            </div>

                            {{-- TURNO --}}
                            <div class="col-md-6">

                                <label class="form-label d-block">
                                    Turno
                                </label>

                                @foreach (\App\Models\Registration::SHIFTS as $value => $label)

                                <div class="form-check form-check-inline">

                                    <input class="form-check-input" type="radio" id="period{{ $loop->index }}"
                                        name="period" value="{{ $value }}" required @checked(old('period')===$value)>

                                    <label class="form-check-label" for="period{{ $loop->index }}">
                                        {{ $label }}
                                    </label>

                                </div>

                                @endforeach

                            </div>

                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">

                            <button type="submit" class="btn btn-primary"
                                @disabled($enrollment && $enrollmentCourses->isEmpty())>
                                <i class="bi bi-person-plus me-1" aria-hidden="true"></i>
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