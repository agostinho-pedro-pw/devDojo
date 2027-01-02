@extends('layouts._admin.main')

@section('title', 'Detalhes do Pagamento')

@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
@endsection

@section('content')
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @include('layouts._admin.sidebar')

    <div class="main-wrapper" id="mainWrapper">
        @include('layouts._admin.header')

        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif

                @php
                    $person = $payment->enrollment ?? $payment->registration;
                    $code =
                        $payment->enrollment?->enrollmentCode ??
                        $payment->registration?->studentId ??
                        '—';
                    $amount =
                        $payment->amount === null
                            ? '—'
                            : number_format((float) $payment->amount, 2, ',', '.') . ' Kz';
                    $paymentDate = $payment->paidAt ?? $payment->created_at;
                @endphp

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Detalhes do Pagamento</h1>
                        <p class="text-muted mb-0">{{ $payment->receiptNumber() ?? '—' }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Voltar</a>
                        <a href="{{ route('payments.receipt', $payment) }}" class="btn btn-primary">
                            <i class="bi bi-file-earmark-pdf me-2" aria-hidden="true"></i>Descarregar recibo
                        </a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-header py-4 px-4">
                        <h2 class="h5 mb-0">{{ $person?->fullName ?? '—' }}</h2>
                    </div>
                    <div class="dashboard-card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Código</span>
                                <span class="fw-semibold">{{ $code }}</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Tipo</span>
                                <span class="fw-semibold">
                                    {{ $payment->type ?? \App\Models\Payment::TYPE_INSCRIPTION }}
                                </span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Estado</span>
                                <span class="fw-semibold">Pago</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Método de pagamento</span>
                                <span class="fw-semibold">{{ filled($payment->method) ? $payment->method : '—' }}</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Valor</span>
                                <span class="fw-semibold">{{ $amount }}</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Data do pagamento</span>
                                <span class="fw-semibold">{{ $paymentDate?->format('d/m/Y') ?? '—' }}</span>
                            </div>
                            @if ($payment->type === \App\Models\Payment::TYPE_TUITION)
                                <div class="col-md-6 col-xl-4">
                                    <span class="small text-muted d-block">Mês da propina</span>
                                    <span class="fw-semibold">{{ $payment->paymentMonthLabel() ?? '—' }}</span>
                                </div>
                                <div class="col-md-6 col-xl-4">
                                    <span class="small text-muted d-block">Ano lectivo</span>
                                    <span class="fw-semibold">{{ $payment->academicYear?->designation ?? '—' }}</span>
                                </div>
                            @endif
                            @if ($person?->idCard)
                                <div class="col-md-6 col-xl-4">
                                    <span class="small text-muted d-block">Número do BI</span>
                                    <span class="fw-semibold">{{ $person->idCard }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
@endsection
