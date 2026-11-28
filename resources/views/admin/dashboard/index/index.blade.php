@extends('layouts.admin')

@section('title', 'Dashboard Principal')

@section('language', 'pt-PT')

@section('head')
<meta name="description" content="sgSchool - Painel moderno de gestão educacional para universidades">
<meta name="keywords" content="educação, painel, universidade, gestão, administração">
<meta name="author" content="Agostinho Pedro">

<!-- Pré-conexão a domínios externos -->
<link rel="preconnect" href="https://images.unsplash.com" crossorigin>
<link rel="preconnect" href="https://ui-avatars.com" crossorigin>
<link rel="dns-prefetch" href="https://flagcdn.com">
{{--Usei o include, para dinamizar a nomeação de nomes nas páginas--}}


<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

<!-- Bibliotecas base (Bootstrap e ícones) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Estilos específicos da página -->
<link rel="stylesheet" href="{{ asset('dashboard/assets/css/dashboard.css') }}">
@endsection

@section('content')

<!-- Saltar para o conteúdo principal (acessibilidade) -->
<a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>

<!-- Elementos necessários para o dashboard.js -->
<div class="search-backdrop" id="searchBackdrop"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<!-- Sidebar -->
@include('layouts._include.dashboard.sidebar')

<!-- Contentor principal -->
<div class="main-wrapper" id="mainWrapper">
    <!-- Cabeçalho -->
    <header class="navbar top-navbar">
        <div class="container-fluid d-flex align-items-center h-100">
            <!-- Menu hambúrguer -->
            <button type="button" class="hamburger-menu" id="sidebarToggle" aria-label="Alternar barra lateral"
                aria-controls="sidebar">
                <i class="bi bi-list"></i>
            </button>

            <!-- Navegação estrutural (desktop) -->
            <nav aria-label="Navegação estrutural do cabeçalho" class="d-none d-lg-block ms-3">
            </nav>
            <!-- Espaçador (desktop) -->
            <div class="flex-grow-1 d-none d-lg-block"></div>

            <!-- Ações à direita -->
            <div class="d-flex align-items-center gap-2">
                <!-- Pesquisa -->
                <div class="search-container">
                    <button type="button" class="btn btn-light btn-icon" id="searchToggle" aria-label="Abrir pesquisa"
                        aria-controls="searchForm">
                        <i class="bi bi-search"></i>
                    </button>

                    <div class="search-form" id="searchForm" role="search" aria-label="Pesquisa no site">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" class="form-control" id="searchInput" aria-label="Pesquisar páginas"
                            placeholder="Pesquisar..." data-bs-toggle="dropdown">
                        <button type="button" class="close-search" id="closeSearch" aria-label="Fechar pesquisa">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>
                <!-- Ações rápidas -->
                <div class="dropdown">
                    <button type="button" class="btn btn-light btn-icon" data-bs-toggle="dropdown"
                        aria-label="Ações rápidas">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="add-student.html"><i
                                    class="bi bi-person-plus me-2"></i>Adicionar Estudante</a></li>
                        <li><a class="dropdown-item" href="add-course.html"><i class="bi bi-book me-2"></i>Adicionar
                                Curso</a></li>
                        <li><a class="dropdown-item" href="add-professor.html"><i
                                    class="bi bi-person-badge me-2"></i>Adicionar Professor</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-calendar-plus me-2"></i>Agendar
                                Evento</a></li>
                    </ul>
                </div>

                <!-- Menu do utilizador -->
                <div class="dropdown">
                    <button type="button" class="btn btn-light d-flex align-items-center" data-bs-toggle="dropdown"
                        aria-label="Menu da conta de Sarah Johnson">
                        {{--Nome do usuario, ou user-rpofile--}}
                        <span class="user-avatar me-2">
                            MH
                        </span>
                        <span class="d-none d-md-inline">Miguel Hamuyela</span>
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Definições</a></li>
                        <!--<li><a class="dropdown-item" href="#"><i class="bi bi-question-circle me-2"></i>Centro de
                                Ajuda</a></li>
                        <li>-->
                        <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Terminar
                                Sessão</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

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
                            <div class="text-muted" style="font-size: 0.75rem;">_</div>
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
                            <div class="stat-value text-primary fw-bold mb-1" style="font-size: 2rem;">0</div>
                            <!-- Total de inscritos no sistema-->
                            <div class="stat-label text-muted mb-2">Matriculados</div>
                            <div class="stat-change text-success small fw-semibold">
                                <!--<i class="bi bi-arrow-up" style="font-size: 12px;"></i> +412-->
                            </div>
                            <div class="text-muted" style="font-size: 0.75rem;">_</div>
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
                            <div class="stat-value text-success fw-bold mb-1" style="font-size: 2rem;">{{ $totalCourses
                                }}</div><!-- Total de inscritos no sistema-->
                            <div class="stat-label text-muted mb-2">Total de Cursos</div>
                            <div class="stat-change text-success small fw-semibold">
                                <!--<i class="bi bi-arrow-up" style="font-size: 12px;"></i> +8-->
                            </div>
                            <div class="text-muted" style="font-size: 0.75rem;">_</div>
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
                                {{ $totalDepartments }}</div><!-- Total de inscritos no sistema-->
                            <div class="stat-label text-muted mb-2">Total de Departamentos</div>
                            <div class="stat-change text-success small fw-semibold">
                                <!--<i class="bi bi-arrow-up" style="font-size: 12px;"></i> +0.3-->
                            </div>
                            <div class="text-muted" style="font-size: 0.75rem;">_</div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Linha de gráficos -->
            <div class="dashboard-row">
                <div class="dashboard-grid grid-cols-3" style="grid-template-columns: 2fr 1fr;">
                    <!-- Gráfico principal -->
                    <div class="chart-wrapper">
                        <div class="dashboard-card-header">
                            <h5 class="dashboard-card-title">Receitas da Universidade</h5>
                        </div>
                        <div class="chart-container-main">
                            <canvas id="earningsChart"></canvas>
                        </div>
                    </div>

                    <!-- Estatísticas laterais -->
                    <div style="display: flex; flex-direction: column; gap: 24px;">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <div class="stats-card-label">Total de Visitas</div>
                                    <div class="stats-card-value">1,500</div>
                                </div>
                                <i class="bi bi-eye text-info" style="font-size: 24px;"></i>
                            </div>
                            <div class="chart-container-small">
                                <canvas id="visitsSparkline"></canvas>
                            </div>
                        </div>

                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <div class="stats-card-label">Visualizações de Página</div>
                                    <div class="stats-card-value">3,000</div>
                                </div>
                                <i class="bi bi-file-text text-success" style="font-size: 24px;"></i>
                            </div>
                            <div class="chart-container-small">
                                <canvas id="pageViewsSparkline"></canvas>
                            </div>
                        </div>

                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <div class="stats-card-label">Taxa de Rejeição</div>
                                    <div class="stats-card-value">42%</div>
                                </div>
                                <i class="bi bi-arrow-up-circle text-warning" style="font-size: 24px;"></i>
                            </div>
                            <div class="chart-container-small">
                                <canvas id="bounceRateSparkline"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Atividade recente -->
            <div class="dashboard-grid grid-cols-2">
                <!-- Estudantes recentes -->
                <div class="dashboard-card">
                    <div class="dashboard-card-header d-flex justify-content-between align-items-center">
                        <h5 class="dashboard-card-title mb-0">Estudantes Recentes</h5>
                        <a href="all-students.html" class="btn btn-outline-primary btn-sm">Ver Todos</a>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex align-items-center px-0 py-3">
                                <img src="https://ui-avatars.com/api/?name=John+Smith&background=0d6efd&color=fff"
                                    alt="John Smith" class="rounded-circle me-3" width="40" height="40" loading="lazy">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">John Smith</h6>
                                    <small class="text-muted">Ciências da Computação - 1.º Ano</small>
                                    <div class="small text-muted">Matriculado há 2 horas</div>
                                </div>
                                <span class="badge bg-success">Activo</span>
                            </div>
                            <div class="list-group-item d-flex align-items-center px-0 py-3">
                                <img src="https://ui-avatars.com/api/?name=Emily+Davis&background=198754&color=fff"
                                    alt="Emily Davis" class="rounded-circle me-3" width="40" height="40" loading="lazy">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Emily Davis</h6>
                                    <small class="text-muted">Biologia - 2.º Ano</small>
                                    <div class="small text-muted">Matriculada há 1 dia</div>
                                </div>
                                <span class="badge bg-success">Activo</span>
                            </div>
                            <div class="list-group-item d-flex align-items-center px-0 py-3">
                                <img src="https://ui-avatars.com/api/?name=Michael+Brown&background=dc3545&color=fff"
                                    alt="Michael Brown" class="rounded-circle me-3" width="40" height="40"
                                    loading="lazy">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Michael Brown</h6>
                                    <small class="text-muted">Matemática - 3.º Ano</small>
                                    <div class="small text-muted">Matriculado há 3 dias</div>
                                </div>
                                <span class="badge bg-warning text-dark">Pendente</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cursos populares -->
                <div class="dashboard-card">
                    <div class="dashboard-card-header d-flex justify-content-between align-items-center">
                        <h5 class="dashboard-card-title mb-0">Cursos Populares</h5>
                        <a href="all-courses.html" class="btn btn-outline-primary btn-sm">Ver Todos</a>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex align-items-center px-0 py-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                    style="width: 40px; height: 40px;">
                                    <i class="bi bi-code-slash" style="color: #0d6efd;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Programação Avançada</h6>
                                    <small class="text-muted">Prof.ª Sarah Johnson</small>
                                    <div class="small text-muted">45 estudantes inscritos</div>
                                </div>
                                <span class="badge bg-success">85% Ocupado</span>
                            </div>
                            <div class="list-group-item d-flex align-items-center px-0 py-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                    style="width: 40px; height: 40px;">
                                    <i class="bi bi-calculator" style="color: #198754;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Cálculo II</h6>
                                    <small class="text-muted">Prof. Michael Chen</small>
                                    <div class="small text-muted">38 estudantes inscritos</div>
                                </div>
                                <span class="badge bg-success">76% Ocupado</span>
                            </div>
                            <div class="list-group-item d-flex align-items-center px-0 py-3">
                                <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                    style="width: 40px; height: 40px;">
                                    <i class="bi bi-microscope" style="color: #0dcaf0;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Laboratório de Biologia</h6>
                                    <small class="text-muted">Prof.ª Lisa Thompson</small>
                                    <div class="small text-muted">28 estudantes inscritos</div>
                                </div>
                                <span class="badge bg-warning text-dark">56% Ocupado</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{--Rodapé--}}
    @include('layouts._include.dashboard.footer')

    <!-- Scripts (Bootstrap, Chart.js e script do painel) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        // Destrói um gráfico já existente no canvas (evita conflito com o main.js)
        function prepararCanvas(id) {
            const el = document.getElementById(id);
            if (!el) return null;
            const existente = Chart.getChart(el);
            if (existente) existente.destroy();
            return el;
        }

        // Mini-gráfico (sparkline) reutilizável
        function criarSparkline(id, valores, cor) {
            const el = prepararCanvas(id);
            if (!el) return;

            new Chart(el, {
                type: 'line',
                data: {
                    labels: valores.map((_, i) => i + 1),
                    datasets: [{
                        data: valores,
                        borderColor: cor,
                        backgroundColor: cor + '22',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { enabled: false } },
                    scales: { x: { display: false }, y: { display: false } }
                }
            });
        }

        // Receitas da Universidade
        const earnings = prepararCanvas('earningsChart');
        if (earnings) {
            new Chart(earnings, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                    datasets: [
                        {
                            label: 'Receitas',
                            data: [3200, 4100, 3800, 5200, 4800, 6100, 5700, 6800, 6300, 7200, 6900, 8000],
                            borderColor: '#0d6efd',
                            backgroundColor: '#0d6efd22',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3
                        },
                        {
                            label: 'Despesas',
                            data: [2400, 2900, 2700, 3500, 3300, 4000, 3800, 4400, 4100, 4700, 4500, 5100],
                            borderColor: '#198754',
                            backgroundColor: '#19875422',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // Sparklines das estatísticas laterais
        criarSparkline('visitsSparkline', [20, 35, 28, 50, 42, 65, 55], '#0dcaf0');
        criarSparkline('pageViewsSparkline', [30, 25, 45, 40, 60, 52, 70], '#198754');
        criarSparkline('bounceRateSparkline', [48, 45, 50, 44, 46, 41, 42], '#ffc107');
    });
    </script>
    <script src="{{ asset('dashboard/assets/js/main.js') }}"></script>

    @endsection