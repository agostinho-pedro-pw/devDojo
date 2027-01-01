@extends('layouts._admin.main')

@section('title', 'Detalhes da candidatura')
@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
    <style>
        .dashboard-content {
            padding: 24px;
        }

        @media (max-width: 575.98px) {
            .dashboard-content {
                padding: 16px;
            }
        }
    </style>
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
                {{-- Cabeçalho da candidatura --}}
                <section class="dashboard-card mb-4" aria-labelledby="enrollment-title">
                    <div class="dashboard-card-body p-4">
                        <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
                            <span class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-semibold flex-shrink-0"
                                style="width: 64px; height: 64px;" aria-hidden="true">
                                {{ $initials ?: '—' }}
                            </span>

                            <div class="flex-grow-1">
                                <h1 class="h3 mb-1" id="enrollment-title">{{ $enrollment->fullName }}</h1>
                                <p class="text-muted mb-2">
                                    {{ $enrollment->course?->courseName ?? 'Curso não indicado' }}
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge text-bg-light border">
                                        Código: {{ $enrollment->enrollmentCode ?? '—' }}
                                    </span>
                                    @if ($enrollment->status === \App\Models\Enrollment::PENDING_STATUS)
                                        <span class="badge text-bg-warning">{{ $enrollment->status }}</span>
                                    @elseif ($enrollment->status === \App\Models\Enrollment::APPROVED_STATUS)
                                        <span class="badge text-bg-success">{{ $enrollment->status }}</span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            {{ $enrollment->status ?: 'Estado não indicado' }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-primary">
                                    Editar
                                </a>
                                <a href="{{ route('enrollments.report', $enrollment) }}"
                                    class="btn btn-outline-secondary" target="_blank" rel="noopener">
                                    <i class="bi bi-download me-1" aria-hidden="true"></i>Descarregar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="row g-4">
                    {{-- Dados pessoais, contactos e candidatura --}}
                    <div class="col-lg-8">
                        <section class="dashboard-card mb-4" aria-labelledby="personal-data-title">
                            <div class="dashboard-card-header">
                                <h2 class="h5 mb-0" id="personal-data-title">Dados pessoais</h2>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <span class="small text-muted d-block">Género</span>
                                        <span class="fw-semibold">{{ $enrollment->gender ?: 'Não indicado' }}</span>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="small text-muted d-block">Data de nascimento</span>
                                        <span class="fw-semibold">
                                            {{ $enrollment->dateOfBirth?->format('d/m/Y') ?? 'Não indicada' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="dashboard-card mb-4" aria-labelledby="contact-title">
                            <div class="dashboard-card-header">
                                <h2 class="h5 mb-0" id="contact-title">Contactos</h2>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <span class="small text-muted d-block">Telefone</span>
                                        <span class="fw-semibold">{{ $enrollment->phone ?: 'Não indicado' }}</span>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="small text-muted d-block">Email</span>
                                        <span class="fw-semibold">{{ $enrollment->email ?: 'Não indicado' }}</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="dashboard-card" aria-labelledby="application-title">
                            <div class="dashboard-card-header">
                                <h2 class="h5 mb-0" id="application-title">Candidatura</h2>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="mb-4">
                                    <span class="small text-muted d-block">Data da candidatura</span>
                                    <span class="fw-semibold">
                                        {{ $enrollment->created_at?->format('d/m/Y H:i') ?? '—' }}
                                    </span>
                                </div>

                                <h3 class="h6 mb-2">Cursos pretendidos</h3>
                                @if (! $enrollment->course && ! $enrollment->course2 && ! $enrollment->course3)
                                    <p class="text-muted mb-0">Não foram indicados cursos.</p>
                                @else
                                    @foreach ([
                                        ['label' => '1.ª opção', 'course' => $enrollment->course],
                                        ['label' => '2.ª opção', 'course' => $enrollment->course2],
                                        ['label' => '3.ª opção', 'course' => $enrollment->course3],
                                    ] as $choice)
                                        @if ($choice['course'])
                                            <div class="d-flex flex-column flex-sm-row gap-1 gap-sm-3 py-2 border-bottom">
                                                <span class="small text-muted">{{ $choice['label'] }}</span>
                                                <span class="fw-semibold">{{ $choice['course']->courseName }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        </section>
                    </div>

                    {{-- Ações e documentos --}}
                    <aside class="col-lg-4" aria-label="Ações e documentos da candidatura">
                        <section class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h2 class="h5 mb-0">Ações</h2>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="d-grid gap-2 mb-4">
                                    @if ($enrollment->status === \App\Models\Enrollment::APPROVED_STATUS
                                        && $enrollment->payment?->status === 'pago')
                                        <form method="POST" action="{{ route('enrollments.accept', $enrollment) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-primary w-100">Matricular</button>
                                        </form>
                                    @else
                                        <p class="small text-muted mb-0">
                                            A matrícula requer candidatura aprovada e pagamento confirmado.
                                        </p>
                                    @endif

                                    <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}"
                                        onsubmit="return confirm('Tem a certeza de que pretende eliminar esta candidatura?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100">Eliminar</button>
                                    </form>
                                </div>

                                <h2 class="h6 mb-3">Documentos enviados</h2>
                                <div class="d-flex flex-column gap-3">
                                    @foreach ($documents as $document)
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark text-muted" aria-hidden="true"></i>
                                            <div class="flex-grow-1">
                                                <span class="d-block fw-semibold">{{ $document['label'] }}</span>
                                                @if ($document['exists'])
                                                    <small class="text-muted">
                                                        @if ($document['size'] >= 1048576)
                                                            {{ number_format($document['size'] / 1048576, 1, ',', '.') }} MB
                                                        @elseif ($document['size'] >= 1024)
                                                            {{ number_format($document['size'] / 1024, 1, ',', '.') }} KB
                                                        @else
                                                            {{ $document['size'] }} B
                                                        @endif
                                                    </small>
                                                @else
                                                    <small class="text-muted">Documento não enviado</small>
                                                @endif
                                            </div>
                                            @if ($document['exists'])
                                                <a href="{{ route('enrollments.documents.show', [$enrollment, $document['key']]) }}"
                                                    class="btn btn-sm btn-outline-primary" target="_blank"
                                                    rel="noopener" aria-label="Ver {{ $document['label'] }}">
                                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    </aside>
                </div>
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>
@endsection
