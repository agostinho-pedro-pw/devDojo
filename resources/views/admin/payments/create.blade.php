@extends('layouts._admin.main')

@section('title', 'Registar Pagamento')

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
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Registar Pagamento</h1>
                        <p class="text-muted mb-0">Pesquise uma candidatura ou um aluno matriculado.</p>
                    </div>
                    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Voltar ao histórico</a>
                </div>

                <div class="dashboard-card mb-3">
                    <form action="{{ route('payments.create') }}" method="GET">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="typeFilter" class="form-label">Tipo</label>
                                <select id="typeFilter" name="type" class="form-select"
                                    onchange="this.form.submit()">
                                    @foreach ($types as $label => $amount)
                                        <option value="{{ $label }}" @selected($type === $label)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="targetSearch" class="form-label">Pesquisa por nome, BI ou código</label>
                                <input type="search" id="targetSearch" name="search" value="{{ $search }}"
                                    class="form-control" placeholder="Introduza um nome, BI ou código">
                            </div>
                            <div class="col-md-2 d-grid">
                                <button type="submit" class="btn btn-outline-primary">Pesquisar</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                Verifique os campos assinalados e tente novamente.
                            </div>
                        @endif

                        @if ($search === '')
                            <div class="alert alert-info" role="status">
                                Pesquise para apresentar
                                {{ $type === \App\Models\Payment::TYPE_INSCRIPTION ? 'candidaturas não pagas' : 'alunos matriculados' }}.
                            </div>
                        @elseif ($targets->isEmpty())
                            <div class="alert alert-warning" role="status">
                                Não foram encontrados registos elegíveis para esta pesquisa.
                            </div>
                        @endif

                        <form action="{{ route('payments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="{{ $type }}">

                            <div class="mb-3">
                                <label for="targetId" class="form-label">
                                    {{ $type === \App\Models\Payment::TYPE_INSCRIPTION ? 'Candidatura' : 'Aluno' }}
                                </label>
                                <select id="targetId" name="target_id"
                                    class="form-select @error('target_id') is-invalid @enderror" required>
                                    <option value="">Seleccione um registo</option>
                                    @foreach ($targets as $target)
                                        @php
                                            $isEnrollment = $target instanceof \App\Models\Enrollment;
                                            $targetCode = $isEnrollment ? $target->enrollmentCode : $target->studentId;
                                            $academicYear = $isEnrollment
                                                ? null
                                                : $target->academicYear?->designation;
                                        @endphp
                                        <option value="{{ $target->id }}" @selected((string) old('target_id') === (string) $target->id)>
                                            {{ $targetCode ?? '—' }} — {{ $target->fullName ?? '—' }}
                                            @if ($target->idCard)
                                                — BI {{ $target->idCard }}
                                            @endif
                                            @if ($academicYear)
                                                — {{ $academicYear }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('target_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="amount" class="form-label">Valor (Kz)</label>
                                    <input id="amount" name="amount" type="number" min="0.01" step="0.01"
                                        value="{{ old('amount', $types[$type]) }}"
                                        class="form-control @error('amount') is-invalid @enderror" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="method" class="form-label">Método de pagamento</label>
                                    <select id="method" name="method"
                                        class="form-select @error('method') is-invalid @enderror" required>
                                        <option value="">Seleccione um método</option>
                                        @foreach ($methods as $method)
                                            <option value="{{ $method }}" @selected(old('method') === $method)>
                                                {{ $method }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="paidAt" class="form-label">Data do pagamento</label>
                                    <input id="paidAt" name="paidAt" type="date"
                                        value="{{ old('paidAt', now()->toDateString()) }}"
                                        class="form-control @error('paidAt') is-invalid @enderror" required>
                                    @error('paidAt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                @if ($type === \App\Models\Payment::TYPE_TUITION)
                                    <div class="col-md-6">
                                        <label for="month" class="form-label">Mês da propina</label>
                                        <select id="month" name="month"
                                            class="form-select @error('month') is-invalid @enderror" required>
                                            <option value="">Seleccione o mês</option>
                                            @foreach ($months as $month => $label)
                                                <option value="{{ $month }}" @selected((string) old('month') === (string) $month)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">O ano lectivo é o associado ao aluno.</small>
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary" @disabled($targets->isEmpty())>
                                    Registar Pagamento
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
@endsection
