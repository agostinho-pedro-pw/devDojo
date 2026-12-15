@extends('layouts._site.main')

@section('title', 'Inscrição Online - sgSchool')
@section('language', 'pt-PT')

@section('head')
<style>
    #onlineEnrollmentForm .section-title {
        margin: 24px 0 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.2);
        font-size: 1.15rem;
        font-weight: 600;
    }

    #onlineEnrollmentForm .form-control {
        min-height: 44px;
    }

    /* Texto mais escuro */
    #onlineEnrollmentForm .form-group>label,
    #onlineEnrollmentForm legend,
    #onlineEnrollmentForm .form-check-label,
    #onlineEnrollmentForm .section-title {
        color: #111 !important;
        opacity: 1 !important;
    }

    #onlineEnrollmentForm .form-control {
        color: #111 !important;
    }

    #onlineEnrollmentForm .form-control::placeholder {
        color: #555;
        opacity: 1;
    }

    #onlineEnrollmentForm .form-text {
        color: #444 !important;
    }

    #probootstrap-content>p {
        color: #222;
    }

    /* Ajusta apenas o modal da inscrição. */
    #paymentModal .modal-dialog {
        width: calc(100% - 1rem);
        max-width: 800px;
    }

    #paymentModal .modal-content {
        width: 100%;
        height: auto;
    }

    #paymentModal .modal-header,
    #paymentModal .modal-footer {
        padding: 1.25rem 1.5rem;
    }

    #paymentModal .modal-body {
        padding: 1.5rem;
        font-size: 1.05rem;
    }

    #paymentModal .modal-body>p {
        margin-bottom: 1.25rem;
    }

    #paymentModal .enrollment-reference {
        padding: 1.25rem !important;
        margin-bottom: 0.75rem !important;
        line-height: 1.5;
    }

    #paymentModal .enrollment-reference-code {
        font-size: 1.1em;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    #paymentModal .enrollment-code {
        margin: 1.25rem 0;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<div class="probootstrap-search" id="probootstrap-search">
    <a href="#" class="probootstrap-close js-probootstrap-close"><i class="icon-cross"></i></a>
    <form action="#">
        <input type="search" name="s" id="search" placeholder="Search a keyword and hit enter...">
    </form>
</div>

<div class="probootstrap-page-wrapper">
    @include('layouts._site.navBar')

    <section class="probootstrap-section probootstrap-section-colored">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-start section-heading probootstrap-animate">
                    <h1 class="mb0">Inscrições Online</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="probootstrap-section probootstrap-section-sm">
        <div class="container">
            <div class="row">
                <div class="col-md-12" id="probootstrap-content">
                    {{-- <h2>Inscrição para Candidatos</h2> --}}
                    <p>Preencha os dados para candidatura abaixo.</p>

                    <form id="onlineEnrollmentForm" action="{{ route('enrollmentsWeb.store') }}" method="POST"
                        class="probootstrap-form" enctype="multipart/form-data">
                        @csrf

                        <h3 class="section-title">Dados pessoais</h3>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="fullName">Nome completo</label>
                                <input type="text" id="fullName" name="fullName" class="form-control"
                                    value="{{ old('fullName') }}" placeholder="Digite o nome completo">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="dateOfBirth">Data de nascimento</label>
                                <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                    value="{{ old('dateOfBirth') }}">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="idCard">Número do Bilhete de Identidade</label>
                                <input type="text" id="idCard" name="idCard" class="form-control"
                                    value="{{ old('idCard') }}" placeholder="Digite o número do Bilhete de Identidade"
                                    maxlength="30" autocomplete="off">
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Género</label>
                                <div class="gender-options">
                                    @foreach (\App\Models\Registration::GENDERS as $gender => $label)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="{{ $gender }}" name="gender"
                                            value="{{ $gender }}" required @checked(old('gender')==$gender)>
                                        <label class="form-check-label" for="{{ $gender }}">{{ $gender }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="phone">Número de telefone</label>
                                <input type="tel" id="phone" name="phone" class="form-control"
                                    value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                    inputmode="numeric">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="email">Endereço de email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    value="{{ old('email') }}" placeholder="exemplo@sgschool.com">
                            </div>
                        </div>

                        <h3 class="section-title">Cursos pretendidos</h3>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="course_id">Primeiro curso</label>
                                <select id="course_id" name="course_id" class="form-control">
                                    <option value="">Selecione o curso</option>
                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('course_id')==$course->id)>
                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="courseId2">Segundo curso (opcional)</label>
                                <select id="courseId2" name="courseId2" class="form-control">
                                    <option value="">Selecione um segundo curso</option>
                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('courseId2')==$course->id)>
                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="courseId3">Terceiro curso (opcional)</label>
                                <select id="courseId3" name="courseId3" class="form-control">
                                    <option value="">Selecione um terceiro curso</option>
                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('courseId3')==$course->id)>
                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h3 class="section-title">Documentos</h3>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="bi">Bilhete de Identidade</label>
                                <input class="form-control" type="file" id="bi" name="bi" accept=".pdf,.png,.jpg,.jpeg"
                                    value="{{ old('bi') }}">
                                <small class="form-text text-muted">Ficheiro até 2 MB.</small>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="certificado">Certificado de habilitação</label>
                                <input class="form-control" type="file" id="certificado" name="certificado"
                                    accept=".pdf,.png,.jpg,.jpeg" value="{{ old('certificado') }}">
                                <small class="form-text text-muted">Ficheiro até 2 MB.</small>
                            </div>
                        </div>

                        <div class="form-group text-end">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Submeter a inscrição
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @include('layouts._site.footer')
</div>

<script src="{{ asset('site/js/vendor/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('site/js/custom.js')}}"></script>

@if (!empty($paymentData))
@php
$enrollmentCode = \App\Models\Enrollment::findOrFail(session('enrollmentReceiptId'))->enrollmentCode;
@endphp
<div class="modal fade show d-block" id="paymentModal" tabindex="-1" role="dialog" aria-modal="true" aria-hidden="false"
    style="background-color: rgba(0, 0, 0, .5);">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content bg-white">
            <div class="modal-header">
                <h5 class="modal-title">Candidatura submetida</h5>
                <button type="button" class="ms-auto ml-auto text-dark text-decoration-none border-0 bg-transparent"
                    style="font-size: 1.75rem; line-height: 1;" aria-label="Fechar" title="Fechar"
                    data-bs-dismiss="modal">
                    &times;
                </button>
            </div>
            <div class="modal-body">
                <p>
                    <strong>Candidato:</strong>
                    {{ $paymentData['candidate'] }}
                </p>

                <p>Referências provisórias:</p>

                @foreach ($paymentData['courses'] as $course)
                <div class="border rounded p-3 mb-2 enrollment-reference">
                    <strong>{{ $course['name'] }}</strong><br>
                    RUPE {{ $course['number'] }}:
                    <strong class="enrollment-reference-code">{{ $course['reference'] }}</strong>
                </div>
                @endforeach

                <p class="enrollment-code">
                    Cód. da inscrição: {{ str_starts_with($enrollmentCode, '#') ? $enrollmentCode : '#'.$enrollmentCode
                    }}
                </p>

                <small class="text-muted">
                    Referências provisórias para teste.
                </small>
            </div>
            <div class="modal-footer">
                <a href="{{ route('enrollmentsWeb.receipt') }}" class="btn btn-primary">
                    Descarregar PDF
                </a>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('paymentModal');
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    });
</script>
@endif
@endsection