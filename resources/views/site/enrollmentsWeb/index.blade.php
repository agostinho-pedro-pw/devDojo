@extends('layouts._site.main')

@section('title', 'Inscrição Online - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <style>
        .online-enrollment .section-title {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1rem;
            padding-bottom: 0.65rem;
            border-bottom: 1px solid rgba(128, 128, 128, 0.2);
            font-size: 1.1rem;
            font-weight: 600;
        }

        .online-enrollment .section-title i {
            color: var(--bs-primary);
        }

        /* Todos os rótulos com o mesmo tamanho e peso */
        .online-enrollment .form-label,
        .online-enrollment legend.form-label {
            font-size: 1rem;
            font-weight: 500;
            line-height: 1.5;
            margin-bottom: 0.5rem;
        }

        /* O legend do Bootstrap é grande e flutuante por defeito: igualamos aos outros rótulos */
        .online-enrollment legend.form-label {
            float: none;
            width: auto;
            padding: 0;
        }

        /* Opções do género alinhadas e com o mesmo tamanho de texto */
        .online-enrollment .form-check-inline {
            margin-right: 1.5rem;
        }

        .online-enrollment .form-check-label {
            font-size: 1rem;
        }

        /* Fundo da página levemente cinzento-azulado, para o cartão branco se destacar */
        main.main .contact.section {
            background-color: #eef0f7;
        }

        /* Cartão do formulário: borda fina e sombra mais forte */
        .online-enrollment .card {
            border: 1px solid rgba(99, 102, 241, 0.18) !important;
            box-shadow: 0 10px 30px rgba(31, 41, 55, 0.15) !important;
        }

        .online-enrollment .form-control,
        .online-enrollment .form-select {
            min-height: 44px;
            border-radius: 8px;
        }

        /* Botão "Submeter a inscrição" com animação */
        .online-enrollment form .btn-primary {
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        /* Hover: sobe de leve e ganha sombra */
        .online-enrollment form .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(99, 102, 241, 0.35);
        }

        /* Ao clicar, desce um pouco */
        .online-enrollment form .btn-primary:active {
            transform: translateY(-1px);
        }

        /* O ícone cresce um pouco no hover */
        .online-enrollment form .btn-primary i {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .online-enrollment form .btn-primary:hover i {
            transform: scale(1.25);
        }
    </style>
@endsection

@section('content')
    @include('layouts._site.navBar')

    <main class="main">
        <section class="contact section">
            <div class="container online-enrollment">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card border-0 rounded-4 shadow-sm">
                            <div class="card-body p-4 p-md-5">
                                <header class="mb-4">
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
                                        <div class="col-md-6">
                                            <label for="academic_year_id" class="form-label">Ano lectivo</label>
                                            <select id="academic_year_id" name="academic_year_id" class="form-select"
                                                required>
                                                <option value="">Selecione o ano lectivo</option>
                                                @foreach ($academicYears as $academicYear)
                                                    <option value="{{ $academicYear->id }}" @selected(old('academic_year_id', $activeAcademicYearId) == $academicYear->id)>
                                                        {{ $academicYear->designation }}
                                                    </option>
                                                @endforeach
                                            </select>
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
                                        <div class="col-md-6">
                                            <label for="fullName" class="form-label">Nome completo</label>
                                            <input type="text" id="fullName" name="fullName" class="form-control"
                                                value="{{ old('fullName') }}" placeholder="Digite o nome completo">
                                            @error('fullName')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="idCard" class="form-label">Número do Bilhete de Identidade</label>
                                            <input type="text" id="idCard" name="idCard" class="form-control"
                                                value="{{ old('idCard') }}"
                                                placeholder="Digite o número do Bilhete de Identidade" maxlength="30"
                                                autocomplete="off">
                                            @error('idCard')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="dateOfBirth" class="form-label">Data de nascimento</label>
                                            <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control"
                                                value="{{ old('dateOfBirth') }}">
                                            @error('dateOfBirth')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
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

                                        <div class="col-md-6">
                                            <label for="phone" class="form-label">Número de telefone</label>
                                            <input type="tel" id="phone" name="phone" class="form-control"
                                                value="{{ old('phone') }}" placeholder="Digite o número de telefone"
                                                inputmode="numeric">
                                            @error('phone')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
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
                                        <div class="col-md-4">
                                            <label for="course_id" class="form-label">Primeiro curso</label>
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

                                        <div class="col-md-4">
                                            <label for="courseId2" class="form-label">Segundo curso (opcional)</label>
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

                                        <div class="col-md-4">
                                            <label for="courseId3" class="form-label">Terceiro curso (opcional)</label>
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
                                        <div class="col-md-6">
                                            <label for="bi" class="form-label">Bilhete de Identidade</label>
                                            <input type="file" id="bi" name="bi" class="form-control"
                                                accept=".pdf,.png,.jpg,.jpeg">
                                            <div class="form-text">Ficheiro até 2 MB.</div>
                                            @error('bi')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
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
                                        <button type="submit" class="btn btn-primary px-4 py-2">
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

    @if (session('enrollment_success') && session('paymentData'))
        <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-white">
                    <div class="modal-header">
                        <h5 class="modal-title" id="paymentModalLabel">Candidatura submetida</h5>
                        <a href="{{ route('enrollmentsWeb.create') }}" class="ms-auto text-dark text-decoration-none"
                            style="font-size: 1.75rem; line-height: 1;" aria-label="Fechar" title="Fechar">
                            &times;
                        </a>
                    </div>

                    <div class="modal-body">
                        <p>
                            <strong>Candidato:</strong>
                            {{ session('paymentData')['candidate'] }}
                        </p>
                        <p>
                            <strong>Código da inscrição:</strong>
                            {{ session('enrollmentCode') }}
                        </p>
                        <p>Referências provisórias:</p>

                        @foreach (session('paymentData')['courses'] as $course)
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
                        <a href="{{ route('enrollmentsWeb.receipt', [
                            'enrollmentCode' => ltrim(session('enrollmentCode'), '#'),
                        ]) }}"
                            class="btn btn-primary">
                            <i class="bi bi-file-earmark-pdf me-2" aria-hidden="true"></i>
                            Descarregar comprovativo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const paymentModal = document.getElementById('paymentModal');

                if (paymentModal) {
                    bootstrap.Modal.getOrCreateInstance(paymentModal).show();
                }
            });
        </script>
    @endif
@endsection
