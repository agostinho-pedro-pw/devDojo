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

        /* Caixa azul da pesquisa: encostada à esquerda */
        .registration-create .search-box {
            max-width: 680px;
            margin-left: 0;
            margin-right: auto;
            padding: 12px 16px;
            border: 1px solid rgba(13, 110, 253, 0.25);
            border-radius: 10px;
            background: rgba(13, 110, 253, 0.05);
        }

        /* Campo e botão de pesquisa juntos, com cantos arredondados só nas pontas */
        .registration-create .search-box .form-control {
            border-radius: 8px 0 0 8px;
        }

        .registration-create .search-box .btn {
            border-radius: 0 8px 8px 0;
        }

        .registration-create .eligible-enrollments {
            max-height: 320px;
            overflow-y: auto;
        }

        /* Título de cada secção, com linha por baixo */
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

        /* Campos e botões com a mesma altura */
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

        /* Campos só de leitura em cinzento */
        .registration-create .form-control[readonly] {
            background-color: rgba(128, 128, 128, 0.1);
        }

        /* Animação do botão "Criar matrícula" (só quando está ativo) */
        .registration-create .btn-matricula {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .registration-create .btn-matricula i {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .registration-create .btn-matricula:not(:disabled):hover,
        .registration-create .btn-matricula:not(:disabled):focus-visible {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(13, 110, 253, 0.35);
        }

        .registration-create .btn-matricula:not(:disabled):hover i,
        .registration-create .btn-matricula:not(:disabled):focus-visible i {
            transform: scale(1.25) rotate(360deg);
        }

        .registration-create .btn-matricula:not(:disabled):active {
            transform: scale(0.97);
        }

        /* Telemóvel */
        @media (max-width: 575.98px) {
            .registration-create .dashboard-content {
                padding: 16px;
            }

            .registration-create .btn {
                width: 100%;
            }

            /* O botão de pesquisa não ocupa a linha toda */
            .registration-create .search-box .btn {
                width: auto;
            }
        }
    </style>
@endsection

@section('content')
    <div class="registration-create">
        <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>

        {{-- Exigidos pelo script do painel --}}
        <div class="search-backdrop" id="searchBackdrop"></div>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        @include('layouts._admin.sidebar')

        <div class="main-wrapper" id="mainWrapper">
            @include('layouts._admin.header')

            <main class="dashboard-content" id="main-content">
                <div class="container-fluid">

                    <div class="mb-4">
                        <h1 class="h3 fw-bold mb-1">Adicionar estudante</h1>
                        <p class="text-muted mb-0">Preencha os dados do estudante para a matrícula.</p>
                    </div>

                    {{-- Mensagens do controller --}}
                    @if (session('success'))
                        <div class="alert alert-success" role="status">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif

                    {{-- Erros de validação --}}
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <p class="fw-semibold mb-1">Verifique os campos do formulário:</p>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="dashboard-card">
                        <div class="dashboard-card-body p-4">

                            {{-- 1. PESQUISA: procura a candidatura pelo código, nome ou BI --}}
                            <form action="{{ route('registrations.create') }}" method="GET" class="search-box mb-4">
                                <label for="enrollmentSearchCode" class="form-label">Código da candidatura, nome ou nº do
                                    bilhete</label>
                                <div class="input-group">
                                    <input type="text" id="enrollmentSearchCode" name="enrollmentCode"
                                        class="form-control" maxlength="255" value="{{ request('enrollmentCode') }}"
                                        placeholder="Digite CAND-00126, o nome ou o nº do bilhete" required autocomplete="off">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-search me-1" aria-hidden="true"></i>Pesquisar
                                    </button>
                                </div>
                                <div id="eligibleEnrollments" class="list-group eligible-enrollments mt-2 d-none">
                                    @foreach ($eligibleEnrollments as $candidate)
                                        @php
                                            $candidateCourses = collect([
                                                $candidate->course,
                                                $candidate->course2,
                                                $candidate->course3,
                                            ])
                                                ->filter()
                                                ->pluck('courseName')
                                                ->implode(', ');
                                        @endphp
                                        <a class="list-group-item list-group-item-action"
                                            href="{{ route('registrations.create', ['enrollmentCode' => $candidate->enrollmentCode]) }}">
                                            <strong>{{ $candidate->enrollmentCode }}</strong>
                                            <span class="d-block">{{ $candidate->fullName }}</span>
                                            <small class="text-muted">
                                                BI: {{ $candidate->idCard }} · Cursos: {{ $candidateCourses }}
                                            </small>
                                        </a>
                                    @endforeach
                                    <div id="noEligibleEnrollment" class="list-group-item d-none">
                                        Nenhuma candidatura encontrada.
                                    </div>
                                </div>
                            </form>

                            @if ($enrollmentSearchMessage)
                                <div class="alert alert-info" role="status">{{ $enrollmentSearchMessage }}</div>
                            @endif

                            {{-- 2. FORMULÁRIO: grava a matrícula --}}
                            <form action="{{ route('registrations.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="studentIdToken" value="{{ $studentIdToken }}">

                                {{-- Dados do aluno: só aparecem depois de encontrar a candidatura --}}
                                @if ($enrollment)
                                    <input type="hidden" name="enrollment" value="{{ $enrollment->id }}">

                                    <h2 class="section-title">
                                        <i class="bi bi-person-circle" aria-hidden="true"></i>Dados do aluno
                                    </h2>

                                    @php
                                        // Rótulo => valor de cada campo só de leitura
                                        $studentFields = [
                                            'Nome completo' => $enrollment->fullName,
                                            'Data de nascimento' => $enrollment->dateOfBirth
                                                ? \Illuminate\Support\Carbon::parse($enrollment->dateOfBirth)->format(
                                                    'd/m/Y',
                                                )
                                                : '',
                                            'Número do bilhete' => $enrollment->idCard,
                                            'Género' => $enrollment->gender,
                                            'Telefone' => $enrollment->phone,
                                            'E-mail' => $enrollment->email,
                                        ];
                                    @endphp

                                    <div class="row g-3 mb-4">
                                        @foreach ($studentFields as $label => $value)
                                            <div class="col-md-6">
                                                <label class="form-label">{{ $label }}</label>
                                                <input type="text" class="form-control" value="{{ $value }}"
                                                    readonly>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <h2 class="section-title">
                                    <i class="bi bi-journal-text" aria-hidden="true"></i>Dados da matrícula
                                </h2>

                                <div class="row g-3">
                                    {{-- Número de estudante (gerado automaticamente) --}}
                                    <div class="col-md-6">
                                        <label for="studentId" class="form-label">Número de estudante</label>
                                        @if (!$enrollment)
                                            {{-- Sem candidatura: campo desativado e vazio --}}
                                            <input type="text" id="studentId" class="form-control" disabled>
                                        @else
                                            {{-- Com candidatura: número de estudante só de leitura --}}
                                            <input type="text" id="studentId" class="form-control"
                                                value="{{ $studentId }}" readonly>
                                        @endif
                                    </div>

                                    {{-- Curso --}}
                                    <div class="col-md-6">
                                        <label for="courseId" class="form-label">Curso</label>

                                        @if (!$enrollment)
                                            {{-- Sem candidatura: campo desativado --}}
                                            <input type="text" id="courseId" class="form-control" disabled>
                                        @elseif ($enrollmentCourses->isEmpty())
                                            <div class="alert alert-info mb-0" role="status">
                                                Esta candidatura não tem cursos associados.
                                            </div>
                                        @elseif ($enrollmentCourses->count() === 1)
                                            {{-- Um curso: só leitura, o id vai escondido --}}
                                            <input type="text" id="courseId" class="form-control"
                                                value="{{ $enrollmentCourses->first()->courseName }}" readonly>
                                            <input type="hidden" name="courseId"
                                                value="{{ $enrollmentCourses->first()->id }}">
                                        @else
                                            {{-- Vários cursos: o utilizador escolhe --}}
                                            <select id="courseId" name="courseId" class="form-select" required>
                                                <option value="">Selecione um curso</option>
                                                @foreach ($enrollmentCourses as $course)
                                                    <option value="{{ $course->id }}" @selected(old('courseId') == $course->id)>
                                                        {{ $course->courseName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>

                                    {{-- Turma --}}
                                    <div class="col-md-6">
                                        <label for="schoolClass" class="form-label">Turma</label>
                                        <select id="schoolClass" name="schoolClassId" class="form-select" required
                                            disabled>
                                            <option value="">Selecione primeiro um curso</option>
                                            @foreach ($schoolClasses as $schoolClass)
                                                @php
                                                    $capacity = (int) ($schoolClass->room?->capacity ?? 0);
                                                    $availablePlaces = max(
                                                        0,
                                                        $capacity - (int) $schoolClass->registered_count,
                                                    );
                                                @endphp
                                                <option value="{{ $schoolClass->id }}"
                                                    data-course="{{ $schoolClass->course_id }}"
                                                    data-available="{{ $availablePlaces }}"
                                                    @disabled($availablePlaces === 0)
                                                    @selected(old('schoolClassId') == $schoolClass->id && $availablePlaces > 0)>
                                                    {{ $schoolClass->className }} -
                                                    {{ \App\Models\Registration::SHIFTS[$schoolClass->period] ?? ucfirst($schoolClass->period) }}
                                                    -
                                                    @if ($availablePlaces > 0)
                                                        {{ $availablePlaces }} vagas disponíveis
                                                    @else
                                                        Lotada
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mt-2">
                                    <div class="col-md-6">
                                        <label for="observation" class="form-label">Observação</label>
                                        <textarea id="observation" name="observation" class="form-control" rows="3">{{ old('observation') }}</textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row g-3">
                                            <div class="col-sm-6">
                                                <label for="photo" class="form-label">Foto tipo passe</label>
                                                <input type="file" id="photo" name="photo" class="form-control"
                                                    accept="image/*">
                                            </div>

                                            <div class="col-sm-6">
                                                <label class="form-label">Foto atual</label>
                                                <div class="d-flex align-items-center">
                                                    <img id="photoPreview"
                                                        src="https://ui-avatars.com/api/?name=Aluno&background=0d6efd&color=fff"
                                                        alt="Foto do candidato" class="rounded"
                                                        style="width: 80px; height: 80px; object-fit: cover;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h2 class="section-title mt-4">
                                    <i class="bi bi-people" aria-hidden="true"></i>Encarregados
                                </h2>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="fatherName" class="form-label">Nome do pai</label>
                                        <input type="text" id="fatherName" name="fatherName" class="form-control"
                                            value="{{ old('fatherName') }}" placeholder="Digite o nome do pai">
                                    </div>

                                    <div class="col-md-4">
                                        <label for="motherName" class="form-label">Nome da mãe</label>
                                        <input type="text" id="motherName" name="motherName" class="form-control"
                                            value="{{ old('motherName') }}" placeholder="Digite o nome da mãe">
                                    </div>

                                    <div class="col-md-4">
                                        <label for="guardianPhone" class="form-label">Número de telefone</label>
                                        <input type="tel" id="guardianPhone" name="guardianPhone"
                                            class="form-control" value="{{ old('guardianPhone') }}"
                                            placeholder="ex: xxxxxxxxx/xxxxxxxxx">
                                    </div>
                                </div>

                                {{-- Botão bloqueado sem candidatura ou sem curso --}}
                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary px-4 btn-matricula"
                                        @disabled(!$enrollment || $enrollmentCourses->isEmpty())>
                                        <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Criar matrícula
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
    <script>
        // Filtra as candidaturas pelo código, nome, BI ou curso.
        const enrollmentSearch = document.getElementById('enrollmentSearchCode');
        const eligibleEnrollmentList = document.getElementById('eligibleEnrollments');
        const eligibleEnrollmentRows = Array.from(
            eligibleEnrollmentList.querySelectorAll('a.list-group-item')
        );
        const noEligibleEnrollment = document.getElementById('noEligibleEnrollment');

        function filterEligibleEnrollments() {
            const search = enrollmentSearch.value.trim().toLocaleLowerCase();
            const showList = search.length > 0;
            let visibleRows = 0;

            eligibleEnrollmentRows.forEach((row) => {
                const matches = row.textContent.toLocaleLowerCase().includes(search);
                row.classList.toggle('d-none', !showList || !matches);

                if (showList && matches) {
                    visibleRows += 1;
                }
            });

            eligibleEnrollmentList.classList.toggle('d-none', !showList);
            noEligibleEnrollment.classList.toggle('d-none', !showList || visibleRows > 0);
        }

        enrollmentSearch.addEventListener('input', () => {
            filterEligibleEnrollments();
        });
        filterEligibleEnrollments();

        // Filtra as turmas pelo curso selecionado.
        const courseField = document.getElementById('courseId');
        const hiddenCourse = document.querySelector('input[type="hidden"][name="courseId"]');
        const classSelect = document.getElementById('schoolClass');
        const classOptions = Array.from(classSelect.querySelectorAll('option[data-course]'));

        function updateSchoolClasses() {
            const courseId = courseField instanceof HTMLSelectElement ?
                courseField.value :
                hiddenCourse?.value || '';
            const selectedClass = classSelect.selectedOptions[0];

            // Sem curso, ou ao mudar para um curso diferente, limpa a turma.
            if (!courseId || (selectedClass?.dataset.course && selectedClass.dataset.course !== courseId)) {
                classSelect.value = '';
            }

            classSelect.disabled = !courseId;
            classOptions.forEach((option) => {
                const matchesCourse = option.dataset.course === courseId;
                option.hidden = !courseId || !matchesCourse;
                option.disabled = !courseId || !matchesCourse || option.dataset.available === '0';
            });
        }

        if (courseField instanceof HTMLSelectElement) {
            courseField.addEventListener('change', () => {
                classSelect.value = '';
                updateSchoolClasses();
            });
        }

        // Aplica o filtro ao carregar, incluindo curso único ou valores antigos.
        updateSchoolClasses();

        // Atualiza a pré-visualização assim que a fotografia é escolhida.
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photoPreview');

        if (photoInput instanceof HTMLInputElement && photoPreview instanceof HTMLImageElement) {
            photoInput.addEventListener('change', () => {
                const photo = photoInput.files?.[0];

                if (photo) {
                    photoPreview.src = URL.createObjectURL(photo);
                }
            });
        }
    </script>
@endsection
