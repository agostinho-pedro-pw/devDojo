@extends('layouts._admin.main')

@section('title', 'Dashboard Principal')

@section('language', 'pt-PT')

@section('head')

    <!-- Pré-conexão a domínios externos -->
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="preconnect" href="https://ui-avatars.com" crossorigin>
    <link rel="dns-prefetch" href="https://flagcdn.com">
    {{-- Usei o include, para dinamizar a nomeação de nomes nas páginas --}}

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Scripts e estilos compilados do painel (os mesmos das outras páginas):
                menu hambúrguer, pesquisa, Bootstrap e ícones -->
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

    <!-- Responsividade do dashboard (só ajusta as colunas e alturas por tamanho de ecrã) -->
    <style>
        /* Cartões de estatísticas: 4 colunas */
        .dashboard-grid.grid-cols-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        /* Gráficos de receitas e matrículas com dimensões iguais */
        .dashboard-grid.charts-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
        }

        .charts-grid>.chart-wrapper,
        .charts-grid>.dashboard-card {
            min-width: 0;
            height: 100%;
        }

        .charts-grid .chart-container-main {
            position: relative;
            height: 320px;
        }

        /* Alturas dos gráficos (o Chart.js precisa de uma altura definida) */
        .chart-container-main {
            position: relative;
            height: 320px;
        }

        .chart-container-small {
            position: relative;
            height: 60px;
        }

        /* Tablets: 2 colunas nos cartões; gráficos empilhados */
        @media (max-width: 991.98px) {
            .dashboard-grid.grid-cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid.charts-grid,
            .dashboard-grid.grid-cols-2 {
                grid-template-columns: 1fr;
            }
        }

        /* Telemóveis: 1 coluna, menos espaço e gráfico mais baixo */
        @media (max-width: 575.98px) {
            .dashboard-grid.grid-cols-4 {
                grid-template-columns: 1fr;
            }

            .dashboard-content {
                padding: 16px;
            }

            .chart-container-main {
                height: 240px;
            }
        }
    </style>
@endsection

@section('content')

    <!-- Saltar para o conteúdo principal (acessibilidade) -->
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>

    <!-- Elementos necessários para o dashboard.js -->
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <!-- Sidebar -->
    @include('layouts._admin.sidebar')

    <!-- Contentor principal -->
    <div class="main-wrapper" id="mainWrapper">
        <!-- Cabeçalho -->
        @include('layouts._admin.header')

        <!-- Conteúdo principal -->
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <!-- Cabeçalho da página -->
                <div class="mb-3">
                    <h1 class="h3 fw-bold"></h1>
                    <p class="text-muted small">
                    </p>
                </div>

                <!-- Linha de cartões de estatísticas -->
                <!-- Cartões dee visualização com dados em tempo real -->
                <div class="dashboard-row">
                    <div class="dashboard-grid grid-cols-4">
                        <div class="dashboard-card">
                            <div class="dashboard-card-body text-center">
                                <div class="mb-3">
                                    <div class="stat-icon-large bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 60px; height: 60px;">
                                        <i class="bi bi-person-badge" style="font-size: 24px; color: #ffc107;"></i>
                                    </div>
                                </div>
                                <div class="stat-value text-warning fw-bold mb-1" style="font-size: 2rem;">
                                    {{ $totalEnrollments }}</div> <!-- Total de inscritos no sistema-->
                                <div class="stat-label text-muted mb-2">Total de inscrições</div>
                                <div class="stat-change text-success small fw-semibold">
                                    <!--<i class="bi bi-arrow-up" style="font-size: 12px;"></i> +3-->
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;"></div>
                            </div>
                        </div>
                        <div class="dashboard-card">
                            <div class="dashboard-card-body text-center">
                                <div class="mb-3">
                                    <div class="stat-icon-large bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 60px; height: 60px;">
                                        <i class="bi bi-people-fill" style="font-size: 24px; color: #0d6efd;"></i>
                                    </div>
                                </div>
                                <div class="stat-value text-primary fw-bold mb-1" style="font-size: 2rem;">
                                    {{ $totalRegistration }}</div>
                                <!-- Total de inscritos no sistema-->
                                <div class="stat-label text-muted mb-2">Matriculados</div>
                                <div class="stat-change text-success small fw-semibold">
                                    <!--<i class="bi bi-arrow-up" style="font-size: 12px;"></i> +412-->
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;"></div>
                            </div>
                        </div>
                        <div class="dashboard-card">
                            <div class="dashboard-card-body text-center">
                                <div class="mb-3">
                                    <div class="stat-icon-large bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 60px; height: 60px;">
                                        <i class="bi bi-book-half" style="font-size: 24px; color: #198754;"></i>
                                    </div>
                                </div>
                                <div class="stat-value text-success fw-bold mb-1" style="font-size: 2rem;">
                                    {{ $totalCourses }}</div><!-- Total de inscritos no sistema-->
                                <div class="stat-label text-muted mb-2">Total de Cursos</div>
                                <div class="stat-change text-success small fw-semibold">
                                    <!--<i class="bi bi-arrow-up" style="font-size: 12px;"></i> +8-->
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;"></div>
                            </div>
                        </div>
                        <div class="dashboard-card">
                            <div class="dashboard-card-body text-center">
                                <div class="mb-3">
                                    <div class="stat-icon-large bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 60px; height: 60px;">
                                        <i class="bi bi-award" style="font-size: 24px; color: #0dcaf0;"></i>
                                    </div>
                                </div>
                                <div class="stat-value text-info fw-bold mb-1" style="font-size: 2rem;">
                                    {{ $totalSchoolClass }}</div><!-- Total de inscritos no sistema-->
                                <div class="stat-label text-muted mb-2">Total de Turmas</div>
                                <div class="stat-change text-success small fw-semibold">
                                    <!--<i class="bi bi-arrow-up" style="font-size: 12px;"></i> +0.3-->
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;"></div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Linha de gráficos -->
                {{-- <div class="dashboard-row">
                    <div class="dashboard-grid charts-grid">
                        <!-- Gráfico principal -->
                        <div class="chart-wrapper">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title">Receitas da Instituição</h5>
                            </div>
                            <div class="chart-container-main">
                                <canvas id="earningsChart"></canvas>
                            </div>
                        </div>
                        <div class="dashboard-card">
                            <div class="dashboard-card-header d-flex justify-content-between align-items-center">
                                <h5 class="dashboard-card-title mb-0">Student Enrollment</h5>
                                <span class="text-muted small">{{ $totalRegistration }} matriculados</span>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="chart-container-main">
                                    <canvas id="enrollmentChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <!-- Atividade recente -->
                <div class="dashboard-grid grid-cols-2">
                    <!-- Estudantes recentes -->
                    <div class="dashboard-card">
                        <div class="dashboard-card-header d-flex justify-content-between align-items-center">
                            <h5 class="dashboard-card-title mb-0">Estudantes Recentes</h5>
                            <a href="{{ route('registrations.index') }}" class="btn btn-outline-primary btn-sm">Ver
                                Todos</a>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="list-group list-group-flush">
                                @forelse ($recentRegistrations as $registration)
                                    @php
                                        $nameParts = preg_split(
                                            '/\s+/',
                                            trim($registration->fullName ?? ''),
                                            -1,
                                            PREG_SPLIT_NO_EMPTY,
                                        );
                                        $initials = collect($nameParts)
                                            ->take(2)
                                            ->map(fn($part) => mb_substr($part, 0, 1))
                                            ->implode('');
                                    @endphp
                                    <div class="list-group-item d-flex align-items-center px-0 py-3">
                                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center bg-primary text-white flex-shrink-0"
                                            style="width: 40px; height: 40px;">
                                            <span class="small fw-semibold">{{ mb_strtoupper($initials ?: 'E') }}</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $registration->fullName ?: '—' }}</h6>
                                            <small
                                                class="text-muted">{{ $registration->course?->courseName ?? '—' }}</small>
                                            <div class="small text-muted">
                                                {{ $registration->created_at->locale('pt')->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="list-group-item px-0 py-3 text-muted">Ainda não há matrículas.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Cursos populares -->
                    <div class="dashboard-card">
                        <div class="dashboard-card-header d-flex justify-content-between align-items-center">
                            <h5 class="dashboard-card-title mb-0">Cursos</h5>
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-sm">Ver Todos</a>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="list-group list-group-flush">
                                @forelse ($popularCourses as $course)
                                    <div class="list-group-item d-flex align-items-center px-0 py-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                            style="width: 40px; height: 40px;">
                                            <i class="bi bi-book-half" style="color: #0d6efd;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $course->courseName ?? '—' }}</h6>
                                        </div>
                                    </div>
                                @empty
                                    <div class="list-group-item px-0 py-3 text-muted">Ainda não há cursos.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- Rodapé --}}
        @include('layouts._admin.footer')

        <!-- Chart.js: biblioteca dos gráficos -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

        <!-- Gráfico SparkLine refeito no layout p«rincipal-->
        <script>
            // Desenha um sparkline (mini gráfico de linha, sem eixos)
            function sparkline(id, dados, cor) {
                new Chart(document.getElementById(id), {
                    type: 'line',
                    data: {
                        labels: dados.map((_, i) => i),
                        datasets: [{
                            data: dados,
                            borderColor: cor,
                            borderWidth: 2,
                            pointRadius: 0,
                            tension: 0.4
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                enabled: false
                            }
                        },
                        scales: {
                            x: {
                                display: false
                            },
                            y: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Gráfico de estudantes matriculados
            new Chart(document.getElementById('enrollmentChart'), {
                type: 'bar',
                data: {
                    labels: ['Matriculados'],
                    datasets: [{
                        label: 'Estudantes',
                        data: [{{ $totalRegistration }}],
                        backgroundColor: 'rgba(13,110,253,.75)'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // Gráfico principal (valores de exemplo)
            new Chart(document.getElementById('earningsChart'), {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                    datasets: [{
                        data: [12, 19, 14, 22, 18, 26, 24, 30, 27, 33, 31, 38],
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        </script>

    @endsection
