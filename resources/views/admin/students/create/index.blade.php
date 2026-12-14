@extends('layouts._admin.main')

@section('title', 'Matrícula - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<style>
    .registration-create .dashboard-content {
        padding: 24px;
    }

    /* Caixa de pesquisa da candidatura */
    .registration-create .search-box {
        padding: 16px;
        border: 1px solid rgba(13, 110, 253, 0.25);
        border-radius: 10px;
        background: rgba(13, 110, 253, 0.05);
    }

    /* Título de cada secção */
    .registration-create .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(128, 128, 128, 0.2);
        font-size: 1.05rem;
        font-weight: 600;
    }

    .registration-create .section-title i {
        color: #0d6efd;
    }

    /* Campos */
    .registration-create .form-label {
        font-size: 0.95rem;
        font-weight: 500;
    }

    .registration-create .form-control,
    .registration-create .form-select,
    .registration-create .btn {
        min-height: 44px;
        border-radius: 8px;
    }

    /* Campos só de leitura ficam acinzentados */
    .registration-create .form-control[readonly] {
        background-color: rgba(128, 128, 128, 0.1);
    }

    @media (max-width: 575.98px) {
        .registration-create .dashboard-content {
            padding: 16px;
        }

        .registration-create .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="registration-create">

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
                    <h1 class="h3 fw-bold mb-1">Adicionar estudante</h1>
                    <p class="text-muted mb-0">
                        Preencha os dados do estudante para a matrícula.
                    </p>
                </div>

                {{-- Mensagens do controller e erros de validação --}}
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

                        {{-- Pesquisa da candidatura pelo código (GET: só consulta) --}}
                        <form action="{{ route('registrations.create') }}" method="GET" class="search-box mb-4">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-6">
                                    <label for="enrollmentSearchCode" class="form-label">Código da candidatura</label>
                                    <input type="text" id="enrollmentSearchCode" name="enrollmentCode"
                                        class="form-control" maxlength="20" value="{{ request('enrollmentCode') }}"
                                        placeholder="Digite o código e prima Enter" required>
                                </div>
                                <div class="col-sm-auto">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-search me-1" aria-hidden="true"></i>
                                        Pesquisar
                                    </button>
                                </div>
                            </div>
                        </form>

                        @if ($enrollmentSearchMessage)
                        <div class="alert alert-info" role="status">
                            {{ $enrollmentSearchMessage }}
                        </div>
                        @endif

                        {{-- Formulário que grava a matrícula --}}
                        <form action="{{ route('registrations.store') }}" method="POST">

                            @csrf

                            <input type="hidden" name="studentIdToken" value="{{ $studentIdToken }}">

                            {{-- Dados do aluno: só aparecem quando há uma candidatura --}}
                            <section id="student-data" class="mb-4" @unless ($enrollment) hidden @endunless>

                                <h2 class="section-title">
                                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                                    Dados do aluno
                                </h2>

                                {{-- MATRÍCULA ATRAVÉS DE CANDIDATURA (campos só de leitura) --}}
                                @if ($enrollment)

                                <input type="hidden" name="enrollment" value="{{ $enrollment->id }}">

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
                                        <input type="text" id="idCard" class="form-control"
                                            value="{{ $enrollment->idCard }}" readonly>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Género</label>
                                        <input type="text" class="form-control"
                                            value="{{ old('gender', $enrollment->gender) }}" readonly>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Telefone</label>
                                        <input type="text" class="form-control"
                                            value="{{ old('phone', $enrollment->phone) }}" readonly>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">E-mail</label>
                                        <input type="text" class="form-control"
                                            value="{{ old('email', $enrollment->email) }}" readonly>
                                    </div>

                                </div>

                                {{-- MATRÍCULA MANUAL --}}
                                @else

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label for="fullName" class="form-label">Nome completo</label>
                                        <input type="text" id="fullName" name="fullName" class="form-control"
                                            value="{{ old('fullName') }}" placeholder="Digite o nome completo" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                        <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                            value="{{ old('dateOfBirth') }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="idCard" class="form-label">Número do bilhete</label>
                                        <input type="text" id="idCard" name="idCard" class="form-control"
                                            value="{{ old('idCard') }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block">Género</label>

                                        @foreach (\App\Models\Registration::GENDERS as $value => $label)
                                        <div class="form-check form-check-inline mt-2">
                                            <input class="form-check-input" type="radio" id="gender{{ $loop->index }}"
                                                name="gender" value="{{ $value }}" required
                                                @checked(old('gender')===$value)>
                                            <label class="form-check-label" for="gender{{ $loop->index }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Telefone</label>
                                        <input type="tel" id="phone" name="phone" class="form-control"
                                            value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                            required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            value="{{ old('email') }}" placeholder="exemplo@email.com" required>
                                    </div>

                                </div>

                                @endif

                            </section>

                            <h2 class="section-title">
                                <i class="bi bi-journal-text" aria-hidden="true"></i>
                                Dados da matrícula
                            </h2>

                            <div class="row g-3">

                                {{-- NÚMERO DE ESTUDANTE: só de leitura com candidatura --}}
                                <div class="col-md-6">
                                    <label for="studentId" class="form-label">Número de estudante</label>
                                    @if ($enrollment)
                                    <input type="text" id="studentId" class="form-control" value="{{ $studentId }}"
                                        readonly>
                                    @else
                                    <input type="text" id="studentId" class="form-control" value="" disabled>
                                    @endif
                                </div>

                                {{-- CURSO: 1 escolhido = só leitura; mais de 1 = lista --}}
                                <div class="col-md-6">

                                    @if ($enrollment)

                                    @if ($enrollmentCourses->count() === 1)

                                    <label class="form-label">Curso</label>
                                    <input type="text" class="form-control"
                                        value="{{ $enrollmentCourses->first()->courseName }}" readonly>
                                    <input type="hidden" name="courseId" value="{{ $enrollmentCourses->first()->id }}">

                                    @elseif ($enrollmentCourses->isNotEmpty())

                                    <label for="enrollmentCourse" class="form-label">Curso</label>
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
                                        Esta candidatura não tem cursos associados. Não é possível criar uma matrícula
                                        sem um curso selecionado na inscrição.
                                    </div>

                                    @endif

                                    @else

                                    <label for="course" class="form-label">Curso</label>
                                    <input type="text" id="course" class="form-control" value="" disabled>

                                    @endif

                                </div>

                                {{-- TURMA --}}
                                <div class="col-md-6">
                                    <label for="schoolClass" class="form-label">Turma</label>
                                    <select id="schoolClass" name="schoolClassId" class="form-select" required>
                                        <option value="">Selecione uma turma</option>

                                        @foreach ($schoolClasses as $schoolClass)
                                        <option value="{{ $schoolClass->id }}" @selected((string)
                                            old('schoolClassId')===(string) $schoolClass->id)>
                                            {{ $schoolClass->className }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- TURNO --}}
                                <div class="col-md-6">
                                    <label class="form-label d-block">Turno</label>

                                    @foreach (\App\Models\Registration::SHIFTS as $value => $label)
                                    <div class="form-check form-check-inline mt-2">
                                        <input class="form-check-input" type="radio" id="period{{ $loop->index }}"
                                            name="period" value="{{ $value }}" required
                                            @checked(old('period')===$value)>
                                        <label class="form-check-label" for="period{{ $loop->index }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>

                            </div>

                            {{-- Botão bloqueado se a candidatura não tiver curso --}}
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary px-4" @disabled($enrollment &&
                                    $enrollmentCourses->isEmpty())>
                                    <i class="bi bi-person-plus me-1" aria-hidden="true"></i>
                                    Criar matrícula
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </main>

        @include('layouts._admin.footer')

    </div>
</div>
@endsection