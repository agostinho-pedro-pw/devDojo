@extends('layouts.main')

@section('title', 'Editar Curso - sgSchool')
@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<style>
    .course-edit-page .dashboard-content {
        padding: 24px;
    }

    .course-edit-page .course-form-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a;
    }

    .course-edit-page .course-form-card-body {
        padding: 24px;
    }

    .course-edit-page .form-label {
        margin-bottom: .5rem;
        font-weight: 500;
    }

    .course-edit-page .form-control,
    .course-edit-page .form-select {
        min-height: 44px;
        border-radius: 6px;
    }

    @media (max-width: 575.98px) {
        .course-edit-page .dashboard-content {
            padding: 16px;
        }

        .course-edit-page .course-form-card-body {
            padding: 18px;
        }
    }
</style>
@endsection

@section('content')
<div class="course-edit-page">
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('layouts.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts.header')

        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Editar Curso</h1>
                    <p class="text-muted mb-0">Atualize os dados do curso.</p>
                </div>

                @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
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

                <div class="course-form-card">
                    <div class="course-form-card-body">
                        <form action="{{ route('courses.update', $course) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="courseCode" class="form-label">Código do Curso</label>
                                    <input type="text" class="form-control @error('courseCode') is-invalid @enderror"
                                        id="courseCode" name="courseCode"
                                        value="{{ old('courseCode', $course->courseCode) }}" placeholder="Ex.: INF"
                                        required>
                                    @error('courseCode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="courseName" class="form-label">Nome do Curso</label>
                                    <input type="text" class="form-control @error('courseName') is-invalid @enderror"
                                        id="courseName" name="courseName"
                                        value="{{ old('courseName', $course->courseName) }}"
                                        placeholder="Ex.: Multimédia" required>
                                    @error('courseName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="department_id" class="form-label">Departamento</label>
                                    <select class="form-select @error('department_id') is-invalid @enderror"
                                        id="department_id" name="department_id" required>
                                        <option value="">Selecione um departamento</option>
                                        @foreach ($departments as $department)
                                        <option value="{{ $department->department_id }}" @selected((string)
                                            old('department_id', $course->department_id) === (string)
                                            $department->department_id)
                                            >
                                            {{ $department->department_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="courseDescription" class="form-label">Descrição do Curso</label>
                                    <textarea class="form-control @error('courseDescription') is-invalid @enderror"
                                        id="courseDescription" name="courseDescription" rows="4"
                                        placeholder="Escreva uma breve descrição do curso">{{ old('courseDescription', $course->courseDescription) }}</textarea>
                                    @error('courseDescription')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                                        Atualizar Curso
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
</div>
@endsection