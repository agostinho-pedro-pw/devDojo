@extends('layouts._site.main')

@section('title', 'Inscrição Online - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <style>
        .enrollment-section {
            background: linear-gradient(135deg, #edf3fa, #f5f8fc);
            padding: 48px 0;
        }

        .online-enrollment {
            max-width: 1100px;
        }

        .online-enrollment .enrollment-card {
            background: #fff;
            border: 1px solid #dce5ef;
            border-radius: 22px;
            box-shadow: 0 14px 38px rgba(30, 55, 90, .10);
            overflow: hidden;
        }

        .online-enrollment .enrollment-heading {
            padding: 24px;
            margin-bottom: 28px;
            border-radius: 16px;
            background: #edf4ff;
            border-left: 5px solid #2563a6;
        }

        .online-enrollment .enrollment-heading h1 {
            color: #173b65;
        }

        .online-enrollment .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #173b65;
            font-size: 1.15rem;
            font-weight: 700;
            margin: 26px 0 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #dce5ef;
        }

        .online-enrollment .section-title i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #e8f1ff;
            color: #2563a6;
            flex-shrink: 0;
        }

        .online-enrollment .form-label {
            color: #263b53;
            font-size: .95rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .online-enrollment legend.form-label {
            float: none;
            width: auto;
            padding: 0;
        }

        .online-enrollment .form-control,
        .online-enrollment .form-select {
            width: 100%;
            min-height: 46px;
            border: 1px solid #cbd8e6;
            border-radius: 10px;
            background-color: #fff;
        }

        .online-enrollment .form-control:focus,
        .online-enrollment .form-select:focus {
            border-color: #4285d4;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 166, .14);
        }

        .online-enrollment .form-check-inline {
            margin-right: 16px;
        }

        .online-enrollment .form-text {
            color: #62758a;
        }

        .online-enrollment .submit-btn {
            border: 0;
            border-radius: 10px;
            background: #2563a6;
            font-weight: 600;
            padding: 12px 24px;
        }

        .online-enrollment .submit-btn:hover {
            background: #194c86;
        }

        @media (max-width: 767.98px) {
            .enrollment-section {
                padding: 24px 0;
            }

            .online-enrollment .enrollment-heading {
                padding: 16px;
            }

            .online-enrollment .submit-btn {
                width: 100%;
            }
        }
    </style>
@endsection

@section('content')
    @include('layouts._site.navBar')

    <main class="main">
        <section class="contact section enrollment-section">
            <div class="container online-enrollment">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="enrollment-card">
                            <div class="card-body p-4 p-md-5">
                                <header class="enrollment-heading">
                                    <h1 class="h2 fw-bold mb-2">Inscrição para Candidatos</h1>
                                    <p class="text-muted mb-0">Preencha os dados do candidato abaixo.</p>
                                </header>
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

                                <form action="{{ route('enrollmentsWeb.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <h2 class="section-title">
                                        <i class="bi bi-calendar-event" aria-hidden="true"></i>
                                        Ano lectivo
                                    </h2>
                                    <div class="row g-3 mb-4">
                                        <div class="col-12 col-md-6">
                                            <label for="academic_year_id" class="form-label">Ano lectivo</label>
                                            <select id="academic_year_id" name="academic_year_id" class="form-select"
                                                required disabled>
                                                <option value="">Selecione o ano lectivo</option>
                                                @foreach ($academicYears as $academicYear)
                                                    <option value="{{ $academicYear->id }}" @selected(old('academic_year_id', $activeAcademicYearId) == $academicYear->id)>
                                                        {{ $academicYear->designation }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="academic_year_id"
                                                value="{{ old('academic_year_id', $activeAcademicYearId) }}">
                                            @error('academic_year_id')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <h2 class="section-title">
                                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                                        Dados pessoais
                                    </h2>
                                    <div class="row g-3 mb-4">
                                        <div class="col-12 col-md-6">
                                            <label for="fullName" class="form-label">Nome completo</label>
                                            <input type="text" id="fullName" name="fullName" class="form-control"
                                                value="{{ old('fullName') }}" placeholder="Digite o nome completo">
                                            @error('fullName')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                            <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                                value="{{ old('dateOfBirth') }}">
                                            @error('dateOfBirth')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <fieldset>
                                                <legend class="form-label">Género</legend>
                                                @foreach (array_keys(\App\Models\Registration::GENDERS) as $gender)
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio"
                                                            id="{{ $gender }}" name="gender"
                                                            value="{{ $gender }}" @checked(old('gender') == $gender)>
                                                        <label class="form-check-label"
                                                            for="{{ $gender }}">{{ $gender }}</label>
                                                    </div>
                                                @endforeach
                                            </fieldset>
                                            @error('gender')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="documentType" class="form-label">Tipo de documento</label>
                                            <select id="documentType" name="documentType" class="form-select">
                                                <option value="">Selecione o tipo de documento</option>
                                                @foreach (['Bilhete de Identidade', 'Carta de Condução', 'Passaporte', 'Cartão de Contribuinte'] as $documentType)
                                                    <option value="{{ $documentType }}" @selected(old('documentType') == $documentType)>
                                                        {{ $documentType }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('documentType')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="idCard" class="form-label">Número do documento de
                                                identificação</label>
                                            <input type="text" id="idCard" name="idCard" class="form-control"
                                                value="{{ old('idCard') }}"
                                                placeholder="Digite o número do documento de identificação" maxlength="30"
                                                autocomplete="off">
                                            @error('idCard')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="phone" class="form-label">Número de telefone</label>
                                            <input type="tel" id="phone" name="phone" class="form-control"
                                                value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                                inputmode="numeric">
                                            @error('phone')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="email" class="form-label">Endereço de email</label>
                                            <input type="email" id="email" name="email" class="form-control"
                                                value="{{ old('email') }}" placeholder="exemplo@sgschool.com">
                                            @error('email')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <h2 class="section-title">
                                        <i class="bi bi-mortarboard" aria-hidden="true"></i>
                                        Cursos pretendidos
                                    </h2>
                                    <div class="row g-3 mb-4">
                                        <div class="col-12 col-md-6">
                                            <label for="course_id" class="form-label"> 1ª opção </label>
                                            <select id="course_id" name="course_id" class="form-select" required>
                                                <option value="">Selecione o curso</option>
                                                @foreach ($courses as $course)
                                                    <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('course_id')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="courseId2" class="form-label">2ª opção (opcional)</label>
                                            <select id="courseId2" name="courseId2" class="form-select">
                                                <option value="">Selecione um segundo curso</option>
                                                @foreach ($courses as $course)
                                                    <option value="{{ $course->id }}" @selected(old('courseId2') == $course->id)>
                                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('courseId2')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="courseId3" class="form-label">3ª opção (opcional) </label>
                                            <select id="courseId3" name="courseId3" class="form-select">
                                                <option value="">Selecione um terceiro curso</option>
                                                @foreach ($courses as $course)
                                                    <option value="{{ $course->id }}" @selected(old('courseId3') == $course->id)>
                                                        {{ $course->courseCode }} - {{ $course->courseName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('courseId3')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <h2 class="section-title">
                                        <i class="bi bi-file-earmark-arrow-up" aria-hidden="true"></i>
                                        Documentos
                                    </h2>
                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label for="bi" class="form-label">Bilhete de Identidade</label>
                                            <input type="file" id="bi" name="bi" class="form-control"
                                                accept=".pdf,.png,.jpg,.jpeg">
                                            <div class="form-text">Ficheiro até 2 MB.</div>
                                            @error('bi')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="certificado" class="form-label">Certificado de habilitação</label>
                                            <input type="file" id="certificado" name="certificado"
                                                class="form-control" accept=".pdf,.png,.jpg,.jpeg">
                                            <div class="form-text">Ficheiro até 2 MB.</div>
                                            @error('certificado')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary submit-btn">
                                            <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                                            Submeter a inscrição
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('layouts._site.footer')
@endsection
