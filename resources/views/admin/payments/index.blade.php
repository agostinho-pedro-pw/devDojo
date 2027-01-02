@extends('layouts._admin.main')

@section('title', 'Histórico de Pagamentos')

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

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Histórico de Pagamentos</h1>
                        <p class="text-muted mb-0">{{ $payments->total() }} pagamentos pagos</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('payments.pdf', request()->query()) }}"
                            class="btn btn-outline-secondary {{ $payments->isEmpty() ? 'disabled' : '' }}">
                            <i class="bi bi-printer me-2" aria-hidden="true"></i>Imprimir
                        </a>
                        <a href="{{ route('payments.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Novo Pagamento
                        </a>
                    </div>
                </div>

                <div class="dashboard-card mb-3">
                    <form action="{{ route('payments.index') }}" method="GET">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="courseFilter" class="form-label small">Curso</label>
                                <select id="courseFilter" name="course_id" class="form-select">
                                    <option value="">Todos os cursos</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" @selected($courseId === (string) $course->id)>
                                            {{ $course->courseName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="paymentSearch" class="form-label small">Pesquisa</label>
                                <input type="search" id="paymentSearch" name="search" value="{{ $search }}"
                                    class="form-control" placeholder="Código, nome ou BI">
                            </div>
                            <div class="col-md-2 d-grid">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-search me-2" aria-hidden="true"></i>Pesquisar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-body p-0">
                        @if ($payments->isEmpty())
                            <div class="px-4 py-5 text-center text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                                <p class="fw-semibold mb-1">Não existem pagamentos registados.</p>
                                <p class="small mb-0">Os pagamentos confirmados aparecerão aqui.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table admin-table table-custom table-striped table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">N.º do recibo</th>
                                            <th scope="col">Código</th>
                                            <th scope="col">Nome</th>
                                            <th scope="col">Tipo</th>
                                            <th scope="col">Método de pagamento</th>
                                            <th scope="col">Mês</th>
                                            <th scope="col">Valor</th>
                                            <th scope="col">Data</th>
                                            <th scope="col">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($payments as $payment)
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
                                            <tr>
                                                <td class="text-nowrap">{{ $payment->receiptNumber() ?? '—' }}</td>
                                                <td class="text-nowrap">{{ $code }}</td>
                                                <td>{{ $person?->fullName ?? '—' }}</td>
                                                <td>{{ $payment->type ?? \App\Models\Payment::TYPE_INSCRIPTION }}</td>
                                                <td>{{ filled($payment->method) ? $payment->method : '—' }}</td>
                                                <td>{{ $payment->paymentMonthLabel() ?? '—' }}</td>
                                                <td class="text-nowrap">{{ $amount }}</td>
                                                <td class="text-nowrap">{{ $paymentDate?->format('d/m/Y') ?? '—' }}</td>
                                                <td class="text-center text-nowrap">
                                                    <x-admin.action-menu>
                                                        <li>
                                                            <a class="dropdown-item item-view"
                                                                href="{{ route('payments.show', $payment) }}">
                                                                <i class="bi bi-eye me-2" aria-hidden="true"></i>
                                                                Ver detalhes
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('payments.receipt', $payment) }}">
                                                                <i class="bi bi-file-earmark-pdf me-2"
                                                                    aria-hidden="true"></i>
                                                                Descarregar recibo PDF
                                                            </a>
                                                        </li>
                                                    </x-admin.action-menu>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="p-3">
                                {{ $payments->links('admin.partials.pagination') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
@endsection
