@extends('layouts._site.main') <!-- chama o conteudo da main-->

@section('title', 'Pagina Web - sgSchool')

@section('language', 'pt-PT')

@section('head')

    <style>
        /* Fundo da página levemente cinzento-azulado, para o contentor branco se destacar */
        main.main .contact.section,
        main.main .page-title,
        main.main .page-title .heading {
            background-color: #e8eef7 !important;
        }

        /* Aproxima o formulário do título e acrescenta espaço antes do rodapé. */
        main.main .contact.section {
            padding-top: 1.5rem;
            padding-bottom: 5rem;
        }

        /* Contentor branco da pesquisa: mesma borda e sombra da inscrição online */
        .check-enrollment .form-wrapper {
            background-color: #fff;
            border: 1px solid rgba(26, 58, 102, 0.18);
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

        /* Estilo simples do modal com o resultado da consulta. */
        .enrollment-result-modal .modal-content {
            border: 1px solid #d5d5d5;
            border-radius: 1rem;
        }

        .enrollment-result-modal .modal-header {
            border-bottom: 0;
        }

        .enrollment-result-modal .modal-title,
        .enrollment-result-modal .enrollment-code {
            color: #1a3a66;
        }

        .enrollment-result-modal .enrollment-code {
            border: 2px dashed #1a3a66;
            border-radius: 0.75rem;
            overflow-wrap: anywhere;
        }

        .enrollment-result-modal .table th {
            width: 35%;
            color: #222;
        }

        .enrollment-result-modal .close-result {
            color: #222;
            font-size: 1.75rem;
            line-height: 1;
        }

        .enrollment-result-modal .btn-azul {
            --bs-btn-color: #fff;
            --bs-btn-bg: #1a3a66;
            --bs-btn-border-color: #1a3a66;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #12294a;
            --bs-btn-hover-border-color: #12294a;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #12294a;
            --bs-btn-active-border-color: #12294a;
        }

        @media (max-width: 575.98px) {
            .enrollment-result-modal .table th {
                width: 42%;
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
            <div class="modal fade enrollment-result-modal" id="enrollmentResultModal" tabindex="-1"
                aria-labelledby="enrollmentResultModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content bg-white">
                        <div class="modal-header">
                            <h5 class="modal-title" id="enrollmentResultModalLabel">Estado da inscrição</h5>
                            <a href="{{ route('checkEnrollment') }}" class="ms-auto close-result text-decoration-none"
                                aria-label="Fechar" title="Fechar">
                                &times;
                            </a>
                        </div>

                        <div class="modal-body">
                            @php
                                $status = strtolower($enrollment->status);
                                $paymentStatus = $enrollment->payment?->status ?? 'naoPago';
                                $isPendingStatus = in_array($status, \App\Models\Enrollment::PENDING_STATUSES, true);
                            @endphp

                            <div class="enrollment-code text-center p-3 p-sm-4 mb-4">
                                <div class="fw-semibold">Código oficial da inscrição</div>
                                <div class="fs-2 fw-bold">{{ $enrollment->enrollmentCode }}</div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-4">
                                    <tbody>
                                        <tr>
                                            <th scope="row">Candidato</th>
                                            <td>{{ $enrollment->fullName }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Curso(s) pretendido(s)</th>
                                            <td>
                                                @foreach ([$enrollment->course, $enrollment->course2, $enrollment->course3] as $course)
                                                    @if ($course)
                                                        <div>{{ $course->courseName }}</div>
                                                    @endif
                                                @endforeach
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Estado da inscrição</th>
                                            <td>{{ ucfirst($enrollment->status) }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Pagamento</th>
                                            <td>{{ $paymentStatus === 'pago' ? 'Pago' : 'Não pago' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            @if ($paymentStatus !== 'pago')
                                <div class="border rounded p-3" role="note">
                                    Efetue o pagamento com a referência RUPE do comprovativo para a sua candidatura avançar.
                                </div>
                            @elseif ($status === \App\Models\Enrollment::ACCEPTED_STATUS)
                                <div class="border rounded p-3" role="note">
                                    Candidatura aceite. Dirija-se à secretaria para concluir a matrícula.
                                </div>
                            @elseif ($isPendingStatus)
                                <div class="border rounded p-3" role="note">
                                    Pagamento confirmado. A sua candidatura está em análise.
                                </div>
                            @endif

                            <div class="actions d-flex flex-column flex-sm-row justify-content-center gap-2 mt-4">
                                <a href="{{ route('enrollmentsWeb.receipt', [
                                    'enrollmentCode' => $enrollment->enrollmentCode,
                                ]) }}"
                                    target="_blank" rel="noopener"
                                    class="btn btn-azul">
                                    <i class="bi bi-printer me-2" aria-hidden="true"></i>
                                    Imprimir Comprovativo
                                </a>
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

        @if ($searchValue && $searchError)
            <div class="modal fade enrollment-result-modal" id="enrollmentNotFoundModal" tabindex="-1"
                aria-labelledby="enrollmentNotFoundModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-white">
                        <div class="modal-header">
                            <h5 class="modal-title" id="enrollmentNotFoundModalLabel">Estado da inscrição</h5>
                            <a href="{{ route('checkEnrollment') }}" class="ms-auto close-result text-decoration-none"
                                aria-label="Fechar" title="Fechar">
                                &times;
                            </a>
                        </div>

                        <div class="modal-body">
                            <div class="border rounded p-3" role="note">
                                Inscrição não encontrada. Verifique o código ou o número do BI.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const enrollmentNotFoundModal = document.getElementById('enrollmentNotFoundModal');

                    if (enrollmentNotFoundModal) {
                        bootstrap.Modal.getOrCreateInstance(enrollmentNotFoundModal).show();
                    }
                });
            </script>
        @endif

    @endsection
