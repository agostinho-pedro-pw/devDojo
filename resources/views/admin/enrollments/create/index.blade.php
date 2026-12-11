@extends('layouts.main')

@section('title', 'Inscrição de Candidato - sgSchool')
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

    #registerForm .form-label,
    #registerForm legend.form-label {
        font-size: 1.05rem;
        font-weight: 400;
    }

    #registerForm .form-control,
    #registerForm .form-select {
        min-height: 44px;
    }

    @media (max-width: 575.98px) {
        .dashboard-content {
            padding: 16px;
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
                <h1 class="h3 fw-bold mb-1">Inscrição para Candidatos</h1>
                <p class="text-muted mb-0">
                    Preencha os dados do candidato abaixo.
                </p>
            </div>

            @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
            @endif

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
                <div class="dashboard-card-body p-4">
                    <h2 class="h5 mb-4">
                        <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                        Informações do candidato
                    </h2>

                    <form id="registerForm" method="POST" action="{{ route('enrollments.store') }}"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row gx-4 gy-4">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label">Nome completo</label>
                                <input type="text" id="fullName" name="fullName" class="form-control"
                                    value="{{ old('fullName') }}" placeholder="Digite o nome completo">
                            </div>

                            <div class="col-md-6">
                                <label for="dateOfBirth" class="form-label">
                                    Data de nascimento
                                </label>
                                <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                    value="{{ old('dateOfBirth') }}">
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">
                                    Número de telefone
                                </label>
                                <input type="number" id="phone" name="phone" class="form-control"
                                    value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                    inputmode="numeric">
                            </div>

                            <div class="col-md-6">
                                <label for="idCard" class="form-label">
                                    Número do Bilhete de Identidade
                                </label>
                                <input type="text" id="idCard" name="idCard" class="form-control"
                                    value="{{ old('idCard') }}" placeholder="Digite o número do Bilhete de Identidade"
                                    maxlength="30" autocomplete="off">
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    Endereço de email
                                </label>
                                <input type="email" id="email" name="email" class="form-control"
                                    value="{{ old('email') }}" placeholder="exemplo@sgschool.com">
                            </div>

                            <div class="col-md-6">
                                <fieldset class="mb-2 border-0 p-0">
                                    <legend class="form-label">Género</legend>

                                    @foreach (array_keys(\App\Models\Registration::GENDERS) as $gender)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="{{ $gender }}" name="gender"
                                            value="{{ $gender }}">
                                        <label class="form-check-label" for="{{ $gender }}">{{ $gender
                                            }}</label>
                                    </div>
                                    @endforeach
                                </fieldset>
                            </div>

                            <div class="col-md-6">
                                <label for="course_id" class="form-label">Primeiro curso</label>

                                <select id="course_id" name="course_id" class="form-select">
                                    <option value="">Selecione o curso</option>

                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">
                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="courseId2" class="form-label">Segundo curso (opcional)</label>

                                <select id="courseId2" name="courseId2" class="form-select">
                                    <option value="">Selecione um segundo curso</option>

                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">
                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="courseId3" class="form-label">Terceiro curso (opcional)</label>

                                <select id="courseId3" name="courseId3" class="form-select">
                                    <option value="">Selecione um terceiro curso</option>

                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">
                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="bi" class="form-label">
                                    Bilhete de Identidade
                                </label>
                                <input class="form-control" type="file" id="bi" name="bi" accept=".pdf,.png,.jpg,.jpeg">
                                <div class="form-text">Ficheiro até 2 MB.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="certificado" class="form-label">
                                    Certificado de habilitação
                                </label>
                                <input class="form-control" type="file" id="certificado" name="certificado"
                                    accept=".pdf,.png,.jpg,.jpeg">
                                <div class="form-text">Ficheiro até 2 MB.</div>
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-center">
                                <button type="submit" class="btn btn-primary px-4 py-2">
                                    <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                                    Submeter a inscrição
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</div>
@if (!empty($paymentData))
<div class="modal fade show d-block" id="paymentModal" tabindex="-1" role="dialog" aria-modal="true" aria-hidden="false"
    style="background-color: rgba(0, 0, 0, .5);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white">
            <div class="modal-header">
                <h5 class="modal-title">Candidatura submetida</h5>

                <a href="{{ route('enrollments.index') }}" class="ms-auto ml-auto text-dark text-decoration-none"
                    style="font-size: 1.75rem; line-height: 1;" aria-label="Fechar" title="Fechar">
                    &times;
                </a>
            </div>

            <div class="modal-body">
                <p>
                    <strong>Candidato:</strong>
                    {{ $paymentData['candidate'] }}
                </p>

                <p>Referências provisórias:</p>

                @foreach ($paymentData['courses'] as $course)
                <div class="border rounded p-3 mb-2">
                    <strong>{{ $course['name'] }}</strong><br>
                    RUPE {{ $course['number'] }}: {{ $course['reference'] }}
                </div>
                @endforeach

                <small class="text-muted">
                    Referências provisórias para teste.
                </small>
            </div>

            <div class="modal-footer">
                <a href="{{ route('enrollments.downloadReceipt') }}" class="btn btn-primary">
                    Descarregar PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection