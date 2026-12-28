@extends('layouts._admin.main')

@section('title', 'Inscrição de Candidato - sgSchool')
@section('language', 'pt-PT')

@section('head')

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

    <style>
        .enrollment-dashboard {
            background: linear-gradient(135deg, #edf3fa, #f5f8fc);
            padding: 48px 0;
        }

        .enrollment-dashboard {
            padding: 24px;
        }

        .enrollment-dashboard>.container-fluid {
            max-width: 1100px;
            margin: 0 auto;
        }

        .enrollment-dashboard .dashboard-card {
            background: #fff;
            border: 1px solid #dce5ef;
            border-radius: 22px;
            box-shadow: 0 14px 38px rgba(30, 55, 90, .10);
            overflow: hidden;
        }

        .enrollment-dashboard .enrollment-heading {
            padding: 24px;
            margin-bottom: 28px;
            border-radius: 16px;
            background: #edf4ff;
            border-left: 5px solid #2563a6;
        }

        .enrollment-dashboard .enrollment-heading h1 {
            color: #173b65;
        }

        .enrollment-dashboard .section-title {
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

        .enrollment-dashboard .section-title i {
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

        .enrollment-dashboard .form-label {
            color: #263b53;
            font-size: .95rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .enrollment-dashboard legend.form-label {
            float: none;
            width: auto;
            padding: 0;
        }

        .enrollment-dashboard .form-control,
        .enrollment-dashboard .form-select {
            width: 100%;
            min-height: 46px;
            border: 1px solid #cbd8e6;
            border-radius: 10px;
            background-color: #fff;
        }

        .enrollment-dashboard .form-control:focus,
        .enrollment-dashboard .form-select:focus {
            border-color: #4285d4;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 166, .14);
        }

        .enrollment-dashboard .form-check-inline {
            margin-right: 16px;
        }

        .enrollment-dashboard .form-text {
            color: #62758a;
        }

        .enrollment-dashboard .submit-btn {
            border: 0;
            border-radius: 10px;
            background: #2563a6;
            font-weight: 600;
            padding: 12px 24px;
        }

        .enrollment-dashboard .submit-btn:hover {
            background: #194c86;
        }

        @media (max-width: 767.98px) {
            .enrollment-dashboard {
                padding: 24px 0;
            }

            .enrollment-dashboard .enrollment-heading {
                padding: 16px;
            }

            .enrollment-dashboard .submit-btn {
                width: 100%;
            }
        }

        .enrollment-dashboard .dashboard-card-body {
            padding: clamp(18px, 3vw, 36px) !important;
        }

        .enrollment-dashboard .section-title {
            margin-top: 28px;
        }

        .enrollment-dashboard .form-check-inline {
            margin-top: 6px !important;
        }

        @media (max-width: 767.98px) {
            .enrollment-dashboard {
                padding: 16px !important;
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

    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')

        <main class="dashboard-content enrollment-dashboard" id="main-content">
            <div class="container-fluid">
                <div class="enrollment-heading">
                    <h1 class="h3 fw-bold mb-1">Inscrição para Candidatos</h1>
                    <p class="text-muted mb-0">
                        Preencha os dados do candidato abaixo.
                    </p>
                </div>

                {{-- Mensagem de sucesso --}}
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Erros de validação --}}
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
                        {{-- enctype é obrigatório para enviar ficheiros --}}
                        <form id="registerForm" method="POST" action="{{ route('enrollments.store') }}"
                            enctype="multipart/form-data">
                            @csrf

                            <h2 class="section-title">
                                <i class="bi bi-calendar-event" aria-hidden="true"></i>
                                Ano lectivo
                            </h2>

                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6">
                                    <label for="academic_year_id" class="form-label">Ano lectivo</label>
                                    <select id="academic_year_id" class="form-select" disabled>
                                        <option value="">Selecione o ano lectivo</option>
                                        @foreach ($academicYears as $academicYear)
                                            <option value="{{ $academicYear->id }}" @selected(old('academic_year_id', $activeAcademicYearId) == $academicYear->id)>
                                                {{ $academicYear->designation }}
                                            </option>
                                        @endforeach
                                    </select>

                                    {{-- Campo desativado não é enviado: este envia o ano lectivo --}}
                                    <input type="hidden" name="academic_year_id" value="{{ $activeAcademicYearId }}">
                                    @error('academic_year_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Secção 1: dados pessoais (old() mantém o valor se houver erro) --}}
                            <h2 class="section-title">
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                                Dados pessoais
                            </h2>

                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6">
                                    <label for="fullName" class="form-label">Nome completo</label>
                                    <input type="text" id="fullName" name="fullName" class="form-control"
                                        value="{{ old('fullName') }}" placeholder="Digite o nome completo">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                    <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                        value="{{ old('dateOfBirth') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    <fieldset>
                                        <legend class="form-label">Género</legend>

                                        {{-- Os géneros vêm do model Registration --}}
                                        @foreach (array_keys(\App\Models\Registration::GENDERS) as $gender)
                                            <div class="form-check form-check-inline mt-2">
                                                <input class="form-check-input" type="radio" id="{{ $gender }}"
                                                    name="gender" value="{{ $gender }}"
                                                    @checked(old('gender') == $gender)>
                                                <label class="form-check-label"
                                                    for="{{ $gender }}">{{ $gender }}</label>
                                            </div>
                                        @endforeach
                                    </fieldset>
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
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="idCard" class="form-label">Número do documento de identificação</label>
                                    <input type="text" id="idCard" name="idCard" class="form-control"
                                        value="{{ old('idCard') }}"
                                        placeholder="Digite o número do documento de identificação" maxlength="30"
                                        autocomplete="off">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="phone" class="form-label">Número de telefone</label>
                                    <input type="tel" id="phone" name="phone" class="form-control"
                                        value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                        inputmode="numeric">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="email" class="form-label">Endereço de email</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        value="{{ old('email') }}" placeholder="exemplo@sgschool.com">
                                </div>
                            </div>

                            {{-- Secção 2: cursos (o candidato pode escolher até 3) --}}
                            <h2 class="section-title">
                                <i class="bi bi-mortarboard" aria-hidden="true"></i>
                                Cursos pretendidos
                            </h2>

                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6">
                                    <label for="course_id" class="form-label"> 1ª opção </label>
                                    <select id="course_id" name="course_id" class="form-select">
                                        <option value="">Selecione o curso</option>

                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                                {{ $course->courseCode }} - {{ $course->courseName }}
                                            </option>
                                        @endforeach
                                    </select>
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
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="courseId3" class="form-label">3ª opção (opcional)</label>
                                    <select id="courseId3" name="courseId3" class="form-select">
                                        <option value="">Selecione um terceiro curso</option>

                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}" @selected(old('courseId3') == $course->id)>
                                                {{ $course->courseCode }} - {{ $course->courseName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Secção 3: documentos do candidato --}}
                            <h2 class="section-title">
                                <i class="bi bi-file-earmark-arrow-up" aria-hidden="true"></i>
                                Documentos
                            </h2>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="bi" class="form-label">Bilhete de Identidade</label>
                                    <input class="form-control" type="file" id="bi" name="bi"
                                        accept=".pdf,.png,.jpg,.jpeg">
                                    <div class="form-text">Ficheiro até 2 MB.</div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="certificado" class="form-label">Certificado de habilitação</label>
                                    <input class="form-control" type="file" id="certificado" name="certificado"
                                        accept=".pdf,.png,.jpg,.jpeg">
                                    <div class="form-text">Ficheiro até 2 MB.</div>
                                </div>
                            </div>

                            {{-- Botão de envio --}}
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary submit-btn btn-submeter">
                                    <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                                    Submeter a inscrição
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>

    {{-- O Modal com as referências de pagamento: só aparece depois de submeter --}}
    @if (!empty($paymentData))
        <div class="modal fade show d-block" id="paymentModal" tabindex="-1" role="dialog" aria-modal="true"
            aria-hidden="false" style="background-color: rgba(0, 0, 0, .5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-white">
                    <div class="modal-header">
                        <h5 class="modal-title">Candidatura submetida</h5>

                        {{-- Fechar volta para a lista de inscrições --}}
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

                        {{-- Uma referência RUPE por cada curso escolhido --}}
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
