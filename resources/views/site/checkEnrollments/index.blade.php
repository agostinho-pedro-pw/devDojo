@extends('layouts._site.main') <!-- chama o conteudo da main-->

@section('title', 'Pagina Web - sgSchool')

@section('language', 'pt-PT')

@section('head')
    <style>
        /* Fundo da página levemente cinzento-azulado, para o contentor branco se destacar */
        main.main .contact.section,
        main.main .page-title,
        main.main .page-title .heading {
            background-color: #eef0f7 !important;
        }

        /* Contentor branco da pesquisa: mesma borda e sombra da inscrição online */
        .check-enrollment .form-wrapper {
            background-color: #fff;
            border: 1px solid rgba(99, 102, 241, 0.18);
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(31, 41, 55, 0.15);
            padding: 2rem 2rem 1.25rem;
        }

        /* Telemóvel: menos espaço interno */
        @media (max-width: 575.98px) {
            .check-enrollment .form-wrapper {
                padding: 1.25rem 1rem 0.75rem;
            }
        }
    </style>
@endsection

@section('content')

    <body class="contact-page">

        @include('layouts._site.navBar')
        <main class="main">

            <!-- Page Title -->
            <div class="page-title">
                <div class="heading">
                    <div class="container">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title">Consulta de Inscrições</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- End Page Title -->
            <section id="contact" class="contact section">
                <div class="container check-enrollment">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="form-wrapper">
                                <form action="{{ route('checkEnrollment') }}" method="GET" role="form"
                                    class="enrollment-search-form">

                                    <div class="row align-items-center g-2">
                                        <div class="col-md-9 form-group">
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-search"></i>
                                                </span>

                                                <input type="text" name="name" class="form-control"
                                                    value="{{ $searchValue }}"
                                                    placeholder="Nº da candidatura ou nº do Bilhete de Identidade" required>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <button type="submit" class="btn w-100">
                                                <i class="bi bi-arrow-right-circle me-2"></i>
                                                Consultar
                                            </button>
                                        </div>
                                    </div>

                                    <div class="my-3">
                                        @if ($searchError)
                                            <div class="alert alert-danger mb-0" role="alert">
                                                {{ $searchError }}
                                            </div>
                                        @endif
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


        </main>

        @include('layouts._site.footer')

        @if ($enrollment)
            <div class="modal fade" id="enrollmentResultModal" tabindex="-1" aria-labelledby="enrollmentResultModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content bg-white">
                        <div class="modal-header">
                            <h5 class="modal-title" id="enrollmentResultModalLabel">Resultado da candidatura</h5>
                            <a href="{{ route('checkEnrollment') }}" class="ms-auto text-dark text-decoration-none"
                                style="font-size: 1.75rem; line-height: 1;" aria-label="Fechar" title="Fechar">
                                &times;
                            </a>
                        </div>

                        <div class="modal-body">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="h-100 p-3 border rounded">
                                                <h6 class="mb-2">
                                                    <i class="bi bi-person me-2" aria-hidden="true"></i>
                                                    Candidato
                                                </h6>
                                                <p class="mb-0">{{ $enrollment->fullName }}</p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="h-100 p-3 border rounded">
                                                <h6 class="mb-2">
                                                    <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                                                    Estado
                                                </h6>
                                                {{-- Pendentes ficam amarelos, aceite verde e os restantes estados vermelhos. --}}
                                                @php
                                                    $status = strtolower($enrollment->status);
                                                    $statusClass = 'bg-danger';

                                                    if (
                                                        in_array(
                                                            $status,
                                                            \App\Models\Enrollment::PENDING_STATUSES,
                                                            true,
                                                        )
                                                    ) {
                                                        $statusClass = 'bg-warning text-dark';
                                                    } elseif ($status === \App\Models\Enrollment::ACCEPTED_STATUS) {
                                                        $statusClass = 'bg-success';
                                                    }
                                                @endphp
                                                <span class="badge {{ $statusClass }}">
                                                    {{ ucfirst($enrollment->status) }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="h-100 p-3 border rounded">
                                                <h6 class="mb-2">
                                                    <i class="bi bi-mortarboard me-2" aria-hidden="true"></i>
                                                    Cursos pretendidos
                                                </h6>
                                                <ul class="mb-0 ps-3">
                                                    @if ($enrollment->course)
                                                        <li>1.º curso: {{ $enrollment->course->courseName }}</li>
                                                    @endif
                                                    @if ($enrollment->course2)
                                                        <li>2.º curso: {{ $enrollment->course2->courseName }}</li>
                                                    @endif
                                                    @if ($enrollment->course3)
                                                        <li>3.º curso: {{ $enrollment->course3->courseName }}</li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const enrollmentResultModal = document.getElementById('enrollmentResultModal');

                    if (enrollmentResultModal) {
                        bootstrap.Modal.getOrCreateInstance(enrollmentResultModal).show();
                    }
                });
            </script>
        @endif

    @endsection
