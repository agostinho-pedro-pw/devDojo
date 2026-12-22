@extends('layouts._admin.main')

@section('title', 'Editar matrícula - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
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
                <h1 class="h3 mb-1">Editar matrícula</h1>
                <p class="text-muted mb-0">
                    Atualize os dados do aluno e da matrícula.
                </p>
            </div>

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

                    <form action="{{ route('registrations.update', $enrollment) }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <h2 class="h5 mb-3">
                            <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                            Dados do aluno
                        </h2>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="fullName" class="form-label">Nome completo</label>

                                <input type="text" id="fullName" name="fullName"
                                    class="form-control @error('fullName') is-invalid @enderror"
                                    value="{{ old('fullName', $enrollment->fullName) }}"
                                    placeholder="Digite o nome completo">

                                @error('fullName')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="dateOfBirth" class="form-label">Data de nascimento</label>

                                <input type="date" id="dateOfBirth" name="dateOfBirth"
                                    class="form-control @error('dateOfBirth') is-invalid @enderror"
                                    value="{{ old('dateOfBirth', $enrollment->dateOfBirth ? \Illuminate\Support\Carbon::parse($enrollment->dateOfBirth)->format('Y-m-d') : '') }}">

                                @error('dateOfBirth')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label d-block">Género</label>

                                @foreach (\App\Models\Registration::GENDERS as $value => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="gender{{ $loop->index }}"
                                        name="gender" value="{{ $value }}" @checked(old('gender', $enrollment->gender)
                                    === $value)>

                                    <label class="form-check-label" for="gender{{ $loop->index }}">
                                        {{ $label }}
                                    </label>
                                </div>
                                @endforeach

                                @error('gender')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Telefone</label>

                                <input type="tel" id="phone" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $enrollment->phone) }}"
                                    placeholder="Digite o número de telefone">

                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">E-mail</label>

                                <input type="email" id="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $enrollment->email) }}" placeholder="exemplo@email.com">

                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr class="my-4">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-journal-text me-2" aria-hidden="true"></i>
                            Dados da matrícula
                        </h2>

                        <div class="row g-3">

                            {{-- CURSO --}}
                            <div class="col-md-6">
                                <label for="courseId" class="form-label">Curso</label>

                                <select id="courseId" name="courseId"
                                    class="form-select @error('courseId') is-invalid @enderror">
                                    <option value="">Selecione um curso</option>

                                    @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" @selected((string) old('courseId', $enrollment->
                                        courseId) === (string) $course->id)>
                                        {{ $course->courseName }}
                                    </option>
                                    @endforeach
                                </select>

                                @error('courseId')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NÚMERO DE ESTUDANTE --}}
                            <div class="col-md-6">
                                <label for="studentId" class="form-label">Número de estudante</label>

                                <input type="text" id="studentId" class="form-control"
                                    value="{{ $enrollment->studentId }}" readonly>
                            </div>

                            {{-- TURMA --}}
                            <div class="col-md-6">
                                <label for="schoolClassId" class="form-label">Turma</label>

                                <select id="schoolClassId" name="schoolClassId"
                                    class="form-select @error('schoolClassId') is-invalid @enderror">
                                    <option value="">Selecione uma turma</option>

                                    @foreach ($schoolClasses as $schoolClass)
                                    <option value="{{ $schoolClass->id }}" @selected((string) old('schoolClassId',
                                        $enrollment->schoolClassId) === (string) $schoolClass->id)>
                                        {{ $schoolClass->className }}
                                    </option>
                                    @endforeach
                                </select>

                                @error('schoolClassId')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- TURNO --}}
                            <div class="col-md-6">
                                <label class="form-label d-block">Turno</label>

                                @foreach (\App\Models\Registration::SHIFTS as $value => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="period{{ $loop->index }}"
                                        name="period" value="{{ $value }}" @checked(old('period', $enrollment->period)
                                    === $value)>

                                    <label class="form-check-label" for="period{{ $loop->index }}">
                                        {{ $label }}
                                    </label>
                                </div>
                                @endforeach

                                @error('period')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr class="my-4">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-card-text me-2" aria-hidden="true"></i>
                            Dados complementares
                        </h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="observation" class="form-label">Observação</label>
                                <textarea id="observation" name="observation" rows="3"
                                    class="form-control @error('observation') is-invalid @enderror">{{ old('observation', $enrollment->observation) }}</textarea>

                                @error('observation')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="photo" class="form-label">Foto tipo passe</label>
                                        <input type="file" id="photo" name="photo"
                                            class="form-control @error('photo') is-invalid @enderror"
                                            accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                        @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6">
                                        <label class="form-label">Foto atual</label>
                                        <div class="d-flex align-items-center">
                                            <img id="photoPreview"
                                                src="{{ $enrollment->photoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($enrollment->photoPath) : 'https://ui-avatars.com/api/?name=' . urlencode($enrollment->fullName ?? 'Aluno') . '&background=0d6efd&color=fff' }}"
                                                alt="Foto do candidato" class="rounded"
                                                style="width: 80px; height: 80px; object-fit: cover;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h2 class="h5 mb-3">
                            <i class="bi bi-people me-2" aria-hidden="true"></i>
                            Encarregados
                        </h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fatherName" class="form-label">Nome do pai</label>
                                <input type="text" id="fatherName" name="fatherName"
                                    class="form-control @error('fatherName') is-invalid @enderror"
                                    value="{{ old('fatherName', $enrollment->fatherName) }}">

                                @error('fatherName')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="motherName" class="form-label">Nome da mãe</label>
                                <input type="text" id="motherName" name="motherName"
                                    class="form-control @error('motherName') is-invalid @enderror"
                                    value="{{ old('motherName', $enrollment->motherName) }}">

                                @error('motherName')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="guardianPhone" class="form-label">Número de telefone</label>
                                <input type="tel" id="guardianPhone" name="guardianPhone"
                                    class="form-control @error('guardianPhone') is-invalid @enderror"
                                    value="{{ old('guardianPhone', $enrollment->guardianPhone) }}"
                                    placeholder="ex: xxxxxxxxx/xxxxxxxxx">

                                @error('guardianPhone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                                Guardar alterações
                            </button>

                            <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                                Voltar à lista
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </main>

    @include('layouts._admin.footer')

</div>

<script>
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