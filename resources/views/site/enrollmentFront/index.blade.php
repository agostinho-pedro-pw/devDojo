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

                    <form id="onlineEnrollmentForm" action="{{ route('site.inscricao.store') }}" method="POST"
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

@if ($enrollmentCode)
<div class="modal fade" id="enrollmentSuccessModal" tabindex="-1" aria-labelledby="enrollmentSuccessModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="enrollmentSuccessModalLabel">Inscrição enviada com sucesso!</h2>
            </div>
            <div class="modal-body text-center">
                <p class="mb-2">Código de inscrição:</p>
                <p class="display-4 fw-bold">{{ $enrollmentCode }}</p>
                <p class="mb-0">Guarde este código para consultar a sua candidatura.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('enrollmentSuccessModal');
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    });
</script>
@endif
@endsection