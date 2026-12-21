@extends('layouts._site.main')

@section('title', 'Inscrição Recebida com Sucesso - sgSchool')
@section('language', 'pt-PT')

@section('head')
    <style>
        main.main .contact.section,
        main.main .page-title,
        main.main .page-title .heading {
            background-color: #e8eef7 !important;
        }

        .enrollment-success .success-card {
            max-width: 900px;
            /* Mantém o ícone abaixo do menu fixo. */
            margin: 3rem auto 0;
            border: 1px solid #d5d5d5;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(31, 41, 55, 0.15);
        }

        /* O código fica em destaque sem comprometer a leitura em ecrãs pequenos. */
        .enrollment-success .enrollment-code {
            overflow-wrap: anywhere;
            border: 2px dashed #1a3a66;
            border-radius: 0.75rem;
            background: #fff;
        }

        .enrollment-success .table th {
            width: 35%;
        }

        /* Cores do comprovativo: azul-escuro e preto. */
        .enrollment-success,
        .enrollment-success h2,
        .enrollment-success h3 {
            color: #222;
        }

        .enrollment-success .text-azul {
            color: #1a3a66;
        }

        .enrollment-success .btn-azul {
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

        .enrollment-success .btn-contorno {
            --bs-btn-color: #1a3a66;
            --bs-btn-border-color: #1a3a66;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #12294a;
            --bs-btn-hover-border-color: #12294a;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #12294a;
            --bs-btn-active-border-color: #12294a;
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
            {{-- <div class="page-title">
                <div class="heading">
                    <div class="container">
                        <div class="row justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title">Inscrição Recebida com Sucesso</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
            <section class="contact section enrollment-success">
                <div class="container py-4">
                    <div class="card success-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="text-center mb-4">
                                <i class="bi bi-check-circle-fill text-azul display-3" aria-hidden="true"></i>
                                <h2 class="h3 mt-3 mb-0">Inscrição Recebida com Sucesso</h2>
                            </div>

                            <div class="enrollment-code text-center p-3 p-sm-4 mb-4">
                                <div class="text-azul fw-semibold">Código oficial da inscrição</div>
                                <div class="fs-2 fw-bold text-azul">{{ $enrollment->enrollmentCode }}</div>
                            </div>

                            @php
                                $paymentStatus = $enrollment->payment?->status ?? 'pendente';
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
                                                {{ ucfirst($enrollment->status) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Pagamento</th>
                                            <td>
                                                {{ $paymentStatus === 'pago' ? 'Pago' : 'Pendente' }}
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

                            <div class="border rounded p-3 mt-4 mb-4" role="note">
                                Guarde o código para consultar o estado da sua candidatura ou apresentar na secretaria.
                            </div>

                            <div class="actions d-flex flex-column flex-sm-row justify-content-center gap-2">
                                <a href="{{ route('enrollmentsWeb.receipt', [
                                    'enrollmentCode' => ltrim($enrollment->enrollmentCode, '#'),
                                ]) }}"
                                    class="btn btn-azul">
                                    <i class="bi bi-printer me-2" aria-hidden="true"></i>
                                    Imprimir Comprovativo
                                </a>
                                <a href="{{ route('checkEnrollment') }}" class="btn btn-contorno">
                                    Consultar Estado
                                </a>
                                <a href="{{ route('homePage') }}" class="btn btn-contorno">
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
