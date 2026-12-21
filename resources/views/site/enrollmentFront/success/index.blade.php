@extends('layouts._site.main')

@section('title', 'Inscrição Recebida com Sucesso - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <style>
        main.main .contact.section,
        main.main .page-title,
        main.main .page-title .heading {
            background-color: #eef0f7 !important;
        }

        .enrollment-success .success-card {
            max-width: 900px;
            margin: 0 auto;
            border: 1px solid rgba(99, 102, 241, 0.18);
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(31, 41, 55, 0.15);
        }

        /* O código fica em destaque sem comprometer a leitura em ecrãs pequenos. */
        .enrollment-success .enrollment-code {
            overflow-wrap: anywhere;
            border: 2px dashed #0d6efd;
            border-radius: 0.75rem;
            background: #eaf3ff;
        }

        .enrollment-success .table th {
            width: 35%;
        }

        @media (max-width: 575.98px) {
            .enrollment-success .success-card .card-body {
                padding: 1.25rem 1rem;
            }

            .enrollment-success .table th {
                width: 42%;
            }
        }

    </style>
@endsection

@section('content')
    <body class="contact-page">
        @include('layouts._site.navBar')

        <main class="main">
            <div class="page-title">
                <div class="heading">
                    <div class="container">
                        <div class="row justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title">Inscrição Recebida com Sucesso</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="contact section enrollment-success">
                <div class="container py-4">
                    <div class="card success-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="text-center mb-4">
                                <i class="bi bi-check-circle-fill text-success display-3" aria-hidden="true"></i>
                                <h2 class="h3 mt-3 mb-0">Inscrição Recebida com Sucesso</h2>
                            </div>

                            <div class="enrollment-code text-center p-3 p-sm-4 mb-4">
                                <div class="text-primary fw-semibold">Código oficial da inscrição</div>
                                <div class="fs-2 fw-bold text-primary">{{ $enrollment->enrollmentCode }}</div>
                            </div>

                            @php
                                $enrollmentStatus = strtolower($enrollment->status);
                                $enrollmentStatusClass = 'bg-danger';
                                $paymentStatus = $enrollment->payment?->status ?? 'pendente';
                                $paymentStatusClass = $paymentStatus === 'pago'
                                    ? 'bg-success'
                                    : 'bg-warning text-dark';

                                if (in_array($enrollmentStatus, \App\Models\Enrollment::PENDING_STATUSES, true)) {
                                    $enrollmentStatusClass = 'bg-warning text-dark';
                                } elseif ($enrollmentStatus === \App\Models\Enrollment::ACCEPTED_STATUS) {
                                    $enrollmentStatusClass = 'bg-success';
                                }
                            @endphp

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-4">
                                    <tbody>
                                        <tr>
                                            <th scope="row">Candidato</th>
                                            <td>{{ $enrollment->fullName }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Número do BI</th>
                                            <td>{{ $enrollment->idCard }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Email</th>
                                            <td>{{ $enrollment->email }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Telefone</th>
                                            <td>{{ $enrollment->phone }}</td>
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
                                            <td>
                                                <span class="badge {{ $enrollmentStatusClass }}">
                                                    {{ ucfirst($enrollment->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Pagamento</th>
                                            <td>
                                                <span class="badge {{ $paymentStatusClass }}">
                                                    {{ $paymentStatus === 'pago' ? 'Pago' : 'Pendente' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h3 class="h5 mb-3">Referências de pagamento</h3>
                            @foreach ($paymentData['courses'] as $course)
                                <div class="border rounded p-3 mb-2">
                                    <strong>{{ $course['name'] }}</strong><br>
                                    RUPE {{ $course['number'] }}: {{ $course['reference'] }}
                                </div>
                            @endforeach

                            <div class="alert alert-info mt-4 mb-4" role="note">
                                Guarde o código para consultar o estado da sua candidatura ou apresentar na secretaria.
                            </div>

                            <div class="actions d-flex flex-column flex-sm-row justify-content-center gap-2">
                                <a href="{{ route('enrollmentsWeb.receipt', [
                                    'enrollmentCode' => ltrim($enrollment->enrollmentCode, '#'),
                                ]) }}" class="btn btn-primary">
                                    <i class="bi bi-printer me-2" aria-hidden="true"></i>
                                    Imprimir Comprovativo
                                </a>
                                <a href="{{ route('checkEnrollment') }}" class="btn btn-outline-primary">
                                    Consultar Estado
                                </a>
                                <a href="{{ route('homePage') }}" class="btn btn-outline-secondary">
                                    Voltar ao Início
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        @include('layouts._site.footer')
    </body>
@endsection
