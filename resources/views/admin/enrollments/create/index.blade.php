@extends('layouts._admin.main')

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

        /* Título de cada secção do formulário */
        #registerForm .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid #adb5bd;
            font-size: 1.05rem;
            font-weight: 600;
        }

        #registerForm .section-title i {
            color: #0d6efd;
        }

        /* Campos */
        #registerForm .form-label {
            font-size: 0.95rem;
            font-weight: 500;
        }

        #registerForm .form-control,
        #registerForm .form-select {
            min-height: 44px;
            border-radius: 8px;
        }

        /* Tipo de documento um pouco mais curto (ecrãs largos) */
        @media (min-width: 992px) {
            #registerForm .campo-tipo {
                width: 21%;
            }

            #registerForm .campo-numero {
                width: 37.333%;
            }
        }

        /* Animação do botão de submeter */
        #registerForm .btn-submeter {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        #registerForm .btn-submeter i {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        #registerForm .btn-submeter:hover,
        #registerForm .btn-submeter:focus-visible {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(13, 110, 253, 0.35);
        }

        #registerForm .btn-submeter:hover i,
        #registerForm .btn-submeter:focus-visible i {
            transform: scale(1.25) rotate(360deg);
        }

        #registerForm .btn-submeter:active {
            transform: scale(0.97);
        }

        @media (max-width: 575.98px) {
            .dashboard-content {
                padding: 16px;
            }

            #registerForm .btn {
                width: 100%;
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

        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <div class="mb-4">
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
                                <div class="col-md-3">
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
                                <div class="col-md-4">
                                    <label for="fullName" class="form-label">Nome completo</label>
                                    <input type="text" id="fullName" name="fullName" class="form-control"
                                        value="{{ old('fullName') }}" placeholder="Digite o nome completo">
                                </div>

                                <div class="col-md-4">
                                    <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                    <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                        value="{{ old('dateOfBirth') }}">
                                </div>

                                <div class="col-md-4">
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

                                <div class="col-md-6 col-lg-3 campo-tipo">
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

                                <div class="col-md-6 col-lg-4 campo-numero">
                                    <label for="idCard" class="form-label">Número do documento de identificação</label>
                                    <input type="text" id="idCard" name="idCard" class="form-control"
                                        value="{{ old('idCard') }}"
                                        placeholder="Digite o número do documento de identificação" maxlength="30"
                                        autocomplete="off">
                                </div>

                                <div class="col-md-6 col-lg-2">
                                    <label for="phone" class="form-label">Número de telefone</label>
                                    <input type="tel" id="phone" name="phone" class="form-control"
                                        value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                        inputmode="numeric">
                                </div>

                                <div class="col-md-6 col-lg-3">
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
                                <div class="col-md-4">
                                    <label for="course_id" class="form-label"> 1ª opcção </label>
                                    <select id="course_id" name="course_id" class="form-select">
                                        <option value="">Selecione o curso</option>

                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                                {{ $course->courseCode }} - {{ $course->courseName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="courseId2" class="form-label">2ª opcção (opcional)</label>
                                    <select id="courseId2" name="courseId2" class="form-select">
                                        <option value="">Selecione um segundo curso</option>

                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}" @selected(old('courseId2') == $course->id)>
                                                {{ $course->courseCode }} - {{ $course->courseName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="courseId3" class="form-label">3ª opcção (opcional)</label>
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
                                <div class="col-md-6">
                                    <label for="bi" class="form-label">Bilhete de Identidade</label>
                                    <input class="form-control" type="file" id="bi" name="bi"
                                        accept=".pdf,.png,.jpg,.jpeg">
                                    <div class="form-text">Ficheiro até 2 MB.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="certificado" class="form-label">Certificado de habilitação</label>
                                    <input class="form-control" type="file" id="certificado" name="certificado"
                                        accept=".pdf,.png,.jpg,.jpeg">
                                    <div class="form-text">Ficheiro até 2 MB.</div>
                                </div>
                            </div>

                            {{-- Botão de envio --}}
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2 btn-submeter">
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
