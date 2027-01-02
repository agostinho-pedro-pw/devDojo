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
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                    <div>
                        <h1 class="h3 mb-1 text-gray-800">Detalhes do Pagamento</h1>
                        <p class="text-muted mb-0">Inscrição {{ $enrollment->enrollmentCode ?? '—' }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Voltar</a>
                        @if ($enrollment->payment?->status !== 'pago')
                            <form action="{{ route('payments.confirm', $enrollment) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success">Confirmar pagamento</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-header py-4 px-4">
                        <h2 class="h5 mb-0">{{ $enrollment->fullName ?? 'Candidato' }}</h2>
                    </div>
                    <div class="dashboard-card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Estado do pagamento</span>
                                <span class="fw-semibold">
                                    {{ $enrollment->payment?->status === 'pago' ? 'Pago' : 'Não pago' }}
                                </span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Data do pagamento</span>
                                <span class="fw-semibold">
                                    {{ $enrollment->payment?->paidAt?->format('d/m/Y H:i') ?? '—' }}
                                </span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Data da candidatura</span>
                                <span class="fw-semibold">
                                    {{ $enrollment->created_at?->format('d/m/Y H:i') ?? '—' }}
                                </span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Telefone</span>
                                <span class="fw-semibold">{{ $enrollment->phone ?? '—' }}</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Email</span>
                                <span class="fw-semibold">{{ $enrollment->email ?? '—' }}</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Número do Bilhete</span>
                                <span class="fw-semibold">{{ $enrollment->idCard ?? '—' }}</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Estado da inscrição</span>
                                <span class="fw-semibold">{{ $enrollment->status }}</span>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <span class="small text-muted d-block">Curso(s) pretendido(s)</span>
                                <span class="fw-semibold">
                                    {{ collect([$enrollment->course, $enrollment->course2, $enrollment->course3])
                                        ->filter()
                                        ->pluck('courseName')
                                        ->implode(', ') ?: '—' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
@endsection
