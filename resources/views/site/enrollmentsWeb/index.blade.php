@extends('layouts._site.main')

@section('title', 'Inscrição Online - sgSchool')
@section('language', 'pt-PT')

@section('content')
    <!-- Barra de navegação -->
    @include('layouts._site.navBar')

    <main class="main">
        <!-- Título da página -->
        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Inscrição Online</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulário de inscrição -->
        <section class="contact section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="form-wrapper">
                            <form action="#" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Erros do formulário -->
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Dados pessoais -->
                                <h2 class="h4 mb-3">Dados pessoais</h2>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6 form-group">
                                        <label for="fullName" class="form-label">Nome completo</label>
                                        <input type="text" id="fullName" name="fullName" class="form-control"
                                            value="{{ old('fullName') }}" placeholder="Digite o nome completo">
                                        @error('fullName')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                        <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                            value="{{ old('dateOfBirth') }}">
                                        @error('dateOfBirth')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label for="idCard" class="form-label">Número do Bilhete de Identidade</label>
                                        <input type="text" id="idCard" name="idCard" class="form-control"
                                            value="{{ old('idCard') }}"
                                            placeholder="Digite o número do Bilhete de Identidade" maxlength="30"
                                            autocomplete="off">
                                        @error('idCard')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <fieldset>
                                            <legend class="form-label">Género</legend>
                                            @foreach (array_keys(\App\Models\Registration::GENDERS) as $gender)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="{{ $gender }}"
                                                        name="gender" value="{{ $gender }}"
                                                        @checked(old('gender') == $gender)>
                                                    <label class="form-check-label"
                                                        for="{{ $gender }}">{{ $gender }}</label>
                                                </div>
                                            @endforeach
                                        </fieldset>
                                        @error('gender')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label for="phone" class="form-label">Número de telefone</label>
                                        <input type="tel" id="phone" name="phone" class="form-control"
                                            value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                            inputmode="numeric">
                                        @error('phone')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label for="email" class="form-label">Endereço de email</label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            value="{{ old('email') }}" placeholder="exemplo@sgschool.com">
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Cursos -->
                                <h2 class="h4 mb-3">Cursos pretendidos</h2>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6 form-group">
                                        <label for="course_id" class="form-label">Primeiro curso</label>
                                        <select id="course_id" name="course_id" class="form-control">
                                            <option value="">Selecione o curso</option>
                                            <option value="1" @selected(old('course_id') == '1')>INF - Informática
                                            </option>
                                            <option value="2" @selected(old('course_id') == '2')>CONT - Contabilidade
                                            </option>
                                            <option value="3" @selected(old('course_id') == '3')>GEST - Gestão</option>
                                        </select>
                                        @error('course_id')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label for="courseId2" class="form-label">Segundo curso (opcional)</label>
                                        <select id="courseId2" name="courseId2" class="form-control">
                                            <option value="">Selecione um segundo curso</option>
                                            <option value="1" @selected(old('courseId2') == '1')>INF - Informática
                                            </option>
                                            <option value="2" @selected(old('courseId2') == '2')>CONT - Contabilidade
                                            </option>
                                            <option value="3" @selected(old('courseId2') == '3')>GEST - Gestão</option>
                                        </select>
                                        @error('courseId2')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label for="courseId3" class="form-label">Terceiro curso (opcional)</label>
                                        <select id="courseId3" name="courseId3" class="form-control">
                                            <option value="">Selecione um terceiro curso</option>
                                            <option value="1" @selected(old('courseId3') == '1')>INF - Informática
                                            </option>
                                            <option value="2" @selected(old('courseId3') == '2')>CONT - Contabilidade
                                            </option>
                                            <option value="3" @selected(old('courseId3') == '3')>GEST - Gestão</option>
                                        </select>
                                        @error('courseId3')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Documentos -->
                                <h2 class="h4 mb-3">Documentos</h2>
                                <div class="row g-3">
                                    <div class="col-md-6 form-group">
                                        <label for="bi" class="form-label">Bilhete de Identidade</label>
                                        <input type="file" id="bi" name="bi" class="form-control"
                                            accept=".pdf,.png,.jpg,.jpeg">
                                        <div class="form-text">Ficheiro até 2 MB.</div>
                                        @error('bi')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label for="certificado" class="form-label">Certificado de habilitação</label>
                                        <input type="file" id="certificado" name="certificado" class="form-control"
                                            accept=".pdf,.png,.jpg,.jpeg">
                                        <div class="form-text">Ficheiro até 2 MB.</div>
                                        @error('certificado')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Envio da inscrição -->
                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        Submeter a inscrição
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Rodapé -->
    @include('layouts._site.footer')
@endsection
