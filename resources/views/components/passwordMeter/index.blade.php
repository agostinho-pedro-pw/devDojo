@extends('layouts._admin.admin')

@section('title', 'Indicador de segurança da palavra-passe - Painel sgSchool')

@section('language', 'pt-PT')

@section('head')
<meta name="description" content="sgSchool - Plataforma moderna de gestão escolar para instituições de ensino">
    <meta name="keywords" content="educação, painel, ensino, gestão, administração">
    <meta name="author" content="Agostinho Pedro">

    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="preconnect" href="https://ui-avatars.com" crossorigin>
    <link rel="dns-prefetch" href="https://flagcdn.com">



    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">


    <!-- Load stylesheets -->




    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            background: #f5f7fa;
            font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif
        }

        .sidebar {
            z-index: 1040;
            background: #1f2937;
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0
        }

        .main-wrapper {
            min-height: 100vh;
            margin-left: 260px;
            transition: margin-left .3s
        }

        .top-navbar {
            background: #fff;
            height: 60px;
            padding: 0 1rem;
            box-shadow: 0 1px 3px #0000001a
        }

        .dashboard-content {
            padding: 24px
        }

        @keyframes pulse {

            0%,
            to {
                opacity: 1
            }

            50% {
                opacity: .5
            }
        }

        .loading {
            background: #e5e7eb;
            animation: 2s cubic-bezier(.4, 0, .6, 1) infinite pulse
        }
    </style>
@endsection

@section('content')

    <!-- Skip to main content for accessibility -->
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>

    <!-- Required DOM elements for dashboard.js -->
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>


    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <h5>
                    <i class="bi bi-mortarboard-fill"></i>
                    sgSchool
                </h5>
                <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Fechar barra lateral">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <nav class="sidebar-nav" aria-label="Navegação principal">
            <div class="menu-section">
                <div class="menu-section-title">Principal</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#dashboardSubmenu" aria-expanded="false">
                            <i class="bi bi-speedometer2"></i>
                            <span>Painel</span>
                        </a>
                        <ul id="dashboardSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="index.html">Painel v.1</a></li>
                            <li><a class="nav-link " href="index-1.html">Painel v.2</a></li>
                            <li><a class="nav-link " href="index-2.html">Painel v.3</a></li>
                            <li><a class="nav-link " href="widgets.html">Elementos</a></li>
                            <li><a class="nav-link " href="analytics.html">Análise de dados</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="events.html">
                            <i class="bi bi-calendar-event"></i>
                            <span>Eventos</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Académico</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#professorsSubmenu" aria-expanded="false">
                            <i class="bi bi-person-badge"></i>
                            <span>Professores</span>
                        </a>
                        <ul id="professorsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="all-professors.html">Todos os professores</a></li>
                            <li><a class="nav-link " href="add-professor.html">Adicionar professor</a></li>
                            <li><a class="nav-link " href="edit-professor.html">Editar professor</a></li>
                            <li><a class="nav-link " href="professor-profile.html">Perfil do professor</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#studentsSubmenu" aria-expanded="false">
                            <i class="bi bi-people"></i>
                            <span>Estudantes</span>
                        </a>
                        <ul id="studentsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="all-students.html">Todos os estudantes</a></li>
                            <li><a class="nav-link " href="add-student.html">Adicionar estudante</a></li>
                            <li><a class="nav-link " href="edit-student.html">Editar estudante</a></li>
                            <li><a class="nav-link " href="student-profile.html">Perfil do estudante</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#coursesSubmenu" aria-expanded="false">
                            <i class="bi bi-book"></i>
                            <span>Cursos</span>
                        </a>
                        <ul id="coursesSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="all-courses.html">Todos os cursos</a></li>
                            <li><a class="nav-link " href="add-course.html">Adicionar curso</a></li>
                            <li><a class="nav-link " href="edit-course.html">Editar curso</a></li>
                            <li><a class="nav-link " href="course-info.html">Informações do curso</a></li>
                            <li><a class="nav-link " href="course-payment.html">Pagamento do curso</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#librarySubmenu" aria-expanded="false">
                            <i class="bi bi-journal-bookmark"></i>
                            <span>Biblioteca</span>
                        </a>
                        <ul id="librarySubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="library-assets.html">Recursos da biblioteca</a></li>
                            <li><a class="nav-link " href="add-library-assets.html">Adicionar recurso da biblioteca</a></li>
                            <li><a class="nav-link " href="edit-library-assets.html">Editar recurso da biblioteca</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#departmentsSubmenu" aria-expanded="false">
                            <i class="bi bi-building"></i>
                            <span>Departamentos</span>
                        </a>
                        <ul id="departmentsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="departments.html">Lista de departamentos</a></li>
                            <li><a class="nav-link " href="add-department.html">Adicionar departamento</a></li>
                            <li><a class="nav-link " href="edit-department.html">Editar departamento</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Comunicação</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#mailboxSubmenu" aria-expanded="false">
                            <i class="bi bi-envelope"></i>
                            <span>Correio</span>
                        </a>
                        <ul id="mailboxSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="mailbox.html">Caixa de entrada</a></li>
                            <li><a class="nav-link " href="mailbox-compose.html">Redigir</a></li>
                            <li><a class="nav-link " href="mailbox-view.html">Ver mensagem</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Interface</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#componentsSubmenu" aria-expanded="false">
                            <i class="bi bi-layout-wtf"></i>
                            <span>Componentes</span>
                        </a>
                        <ul id="componentsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="buttons.html">Botões</a></li>
                            <li><a class="nav-link " href="alerts.html">Alertas</a></li>
                            <li><a class="nav-link " href="modals.html">Modais</a></li>
                            <li><a class="nav-link " href="tabs.html">Separadores</a></li>
                            <li><a class="nav-link " href="accordion.html">Acordeão</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu active" href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#formsSubmenu" aria-expanded="true">
                            <i class="bi bi-card-list"></i>
                            <span>Formulários</span>
                        </a>
                        <ul id="formsSubmenu" class="submenu collapse show list-unstyled">
                            <li><a class="nav-link " href="basic-form-element.html">Formulários básicos</a></li>
                            <li><a class="nav-link " href="advance-form-element.html">Formulários avançados</a></li>
                            <li><a class="nav-link active" href="password-meter.html">Indicador de segurança da palavra-passe</a></li>
                            <li><a class="nav-link " href="multi-upload.html">Carregamento de ficheiros</a></li>
                            <li><a class="nav-link " href="images-cropper.html">Recortador de imagens</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#chartsSubmenu" aria-expanded="false">
                            <i class="bi bi-bar-chart"></i>
                            <span>Gráficos</span>
                        </a>
                        <ul id="chartsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="line-charts.html">Gráficos de linhas</a></li>
                            <li><a class="nav-link " href="area-charts.html">Gráficos de área</a></li>
                            <li><a class="nav-link " href="bar-charts.html">Gráficos de barras</a></li>
                            <li><a class="nav-link " href="c3.html">Gráficos C3</a></li>
                            <li><a class="nav-link " href="peity.html">Gráficos Peity</a></li>
                            <li><a class="nav-link " href="rounded-chart.html">Gráficos arredondados</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#tablesSubmenu" aria-expanded="false">
                            <i class="bi bi-table"></i>
                            <span>Tabelas</span>
                        </a>
                        <ul id="tablesSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="static-table.html">Tabelas estáticas</a></li>
                            <li><a class="nav-link " href="data-table.html">Tabelas de dados</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Ferramentas de desenvolvimento</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link " href="code-editor.html">
                            <i class="bi bi-code-slash"></i>
                            <span>Editor de código</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#uiToolsSubmenu" aria-expanded="false">
                            <i class="bi bi-tools"></i>
                            <span>Componentes da interface</span>
                        </a>
                        <ul id="uiToolsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="preloader.html">Indicadores de carregamento</a></li>
                            <li><a class="nav-link " href="notifications.html">Notificações</a></li>
                            <li><a class="nav-link " href="tree-view.html">Vista em árvore</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#viewersSubmenu" aria-expanded="false">
                            <i class="bi bi-eye"></i>
                            <span>Visualizadores</span>
                        </a>
                        <ul id="viewersSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="pdf-viewer.html">Visualizador de PDF</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#mapsSubmenu" aria-expanded="false">
                            <i class="bi bi-map"></i>
                            <span>Mapas</span>
                        </a>
                        <ul id="mapsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="google-map.html">Mapas interativos</a></li>
                            <li><a class="nav-link " href="data-maps.html">Mapas de dados</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Páginas</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#authSubmenu" aria-expanded="false">
                            <i class="bi bi-shield-lock"></i>
                            <span>Autenticação</span>
                        </a>
                        <ul id="authSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="login.html">Iniciar sessão</a></li>
                            <li><a class="nav-link " href="register.html">Registar</a></li>
                            <li><a class="nav-link " href="lock.html">Lock Screen</a></li>
                            <li><a class="nav-link " href="password-recovery.html">Recuperar palavra-passe</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                            data-bs-target="#errorsSubmenu" aria-expanded="false">
                            <i class="bi bi-exclamation-triangle"></i>
                            <span>Páginas de erro</span>
                        </a>
                        <ul id="errorsSubmenu" class="submenu collapse  list-unstyled">
                            <li><a class="nav-link " href="404.html">Erro 404</a></li>
                            <li><a class="nav-link " href="500.html">Erro 500</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </aside>
    <!-- Main Content Wrapper -->
    <div class="main-wrapper" id="mainWrapper">
        <!-- Header -->
        <header class="navbar top-navbar">
            <div class="container-fluid d-flex align-items-center h-100">
                <!-- Hamburger Menu -->
                <button type="button" class="hamburger-menu" id="sidebarToggle" aria-label="Alternar barra lateral"
                    aria-controls="sidebar">
                    <i class="bi bi-list"></i>
                </button>

                <!-- Breadcrumb for desktop -->
                <nav aria-label="Migalhas de pão do cabeçalho" class="d-none d-lg-block ms-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.html">Página inicial</a></li>
                        <li class="breadcrumb-item active">Indicador de segurança da palavra-passe</li>
                    </ol>
                </nav>

                <!-- Logo for mobile -->
                <div class="navbar-brand d-lg-none fw-bold me-auto">sgSchool</div>

                <!-- Spacer for desktop -->
                <div class="flex-grow-1 d-none d-lg-block"></div>

                <!-- Right Actions -->
                <div class="d-flex align-items-center gap-2">
                    <!-- Search -->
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

                            <ul class="dropdown-menu w-100 mt-2">
                                <li><a class="dropdown-item" href="#">Registo de estudantes</a></li>
                                <li><a class="dropdown-item" href="#">Gestão de cursos</a></li>
                                <li><a class="dropdown-item" href="#">Grade Submission</a></li>
                                <li><a class="dropdown-item" href="#">Diretório do corpo docente</a></li>
                                <li><a class="dropdown-item" href="#">Recursos da biblioteca</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#">Pesquisa avançada</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div class="dropdown">
                        <button type="button" class="btn btn-light btn-icon position-relative" data-bs-toggle="dropdown"
                            id="notificationsToggle" aria-label="Notificações">
                            <i class="bi bi-bell"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 0.6rem;">3</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="width: 320px;">
                            <li class="dropdown-header d-flex align-items-center justify-content-between">
                                <span>Notificações</span>
                                <small class="text-muted">3 novas</small>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="#">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3"
                                            style="width: 40px; height: 40px;">
                                            <i class="bi bi-calendar-check text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">Novo evento</div>
                                            <div class="text-muted small">Feira de ciência a 15 de março</div>
                                            <div class="text-muted small">Há 5 minutos</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="#">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-success bg-opacity-10 p-2 me-3"
                                            style="width: 40px; height: 40px;">
                                            <i class="bi bi-check-circle text-success"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">Trabalho submetido</div>
                                            <div class="text-muted small">O John submeteu o trabalho</div>
                                            <div class="text-muted small">Há 2 horas</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="#">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 me-3"
                                            style="width: 40px; height: 40px;">
                                            <i class="bi bi-exclamation-triangle text-warning"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">Alerta do sistema</div>
                                            <div class="text-muted small">Cópia de segurança da base de dados concluída</div>
                                            <div class="text-muted small">Ontem</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-center" href="notifications.html">
                                    <small>Ver todas as notificações</small>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Quick Actions -->
                    <div class="dropdown">
                        <button type="button" class="btn btn-light btn-icon" data-bs-toggle="dropdown"
                            aria-label="Ações rápidas">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="add-student.html"><i
                                        class="bi bi-person-plus me-2"></i>Adicionar estudante</a></li>
                            <li><a class="dropdown-item" href="add-course.html"><i class="bi bi-book me-2"></i>Adicionar
                                    curso</a></li>
                            <li><a class="dropdown-item" href="add-professor.html"><i
                                        class="bi bi-person-badge me-2"></i>Adicionar professor</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-calendar-plus me-2"></i>Agendar
                                    evento</a></li>
                        </ul>
                    </div>

                    <!-- User Menu -->
                    <div class="dropdown">
                        <button type="button" class="btn btn-light d-flex align-items-center" data-bs-toggle="dropdown"
                            aria-label="Menu da conta de Sarah Johnson">
                            <span class="user-avatar me-2">
                                SJ
                            </span>
                            <span class="d-none d-md-inline">Sarah Johnson</span>
                            <i class="bi bi-chevron-down ms-1"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Perfil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Configurações</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-question-circle me-2"></i>Centro de
                                    ajuda</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Terminar sessão</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="mb-3">
                    <h1 class="h3 font-bold">Indicador de segurança da palavra-passe</h1>
                    <p class="text-muted text-sm">Validação avançada da robustez da palavra-passe e ferramentas de segurança</p>
                </div>

                <!-- Password Strength Meter Row -->
                <div class="dashboard-row">
                    <div class="dashboard-grid grid-cols-2">
                        <!-- Password Strength Test -->
                        <div class="stats-card">
                            <div class="stats-card-label">Analisador da robustez da palavra-passe</div>
                            <div class="mb-3">
                                <label for="passwordTest" class="form-label">Introduza a palavra-passe</label>
                                <div class="password-input-wrapper">
                                    <input type="password" class="form-control" id="passwordTest"
                                        placeholder="Introduza a sua palavra-passe..." autocomplete="new-password">
                                    <button type="button" class="password-toggle" id="passwordToggle" aria-label="Ver">
                                        <i aria-hidden="true" class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="password-strength-meter mb-3">
                                <div class="strength-label-row">
                                    <span class="strength-label">Robustez:</span>
                                    <span class="strength-text" id="strengthText">Introduza uma palavra-passe</span>
                                </div>
                                <div class="strength-bar-container">
                                    <div class="strength-bar" id="strengthBar"></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <div class="metric-small">
                                    <div class="metric-value-sm" id="passwordScore">0</div>
                                    <div class="metric-label-sm">Pontuação</div>
                                </div>
                                <div class="metric-small">
                                    <div class="metric-value-sm" id="passwordLength">0</div>
                                    <div class="metric-label-sm">Comprimento</div>
                                </div>
                            </div>
                        </div>

                        <!-- Password Requirements -->
                        <div class="stats-card">
                            <div class="stats-card-label">Requisitos de segurança</div>
                            <div class="requirements-list">
                                <div class="requirement-item" id="req-length">
                                    <i class="bi bi-circle requirement-icon"></i>
                                    <span>Pelo menos 8 caracteres</span>
                                </div>
                                <div class="requirement-item" id="req-uppercase">
                                    <i class="bi bi-circle requirement-icon"></i>
                                    <span>Letra maiúscula (A-Z)</span>
                                </div>
                                <div class="requirement-item" id="req-lowercase">
                                    <i class="bi bi-circle requirement-icon"></i>
                                    <span>Letra minúscula (a-z)</span>
                                </div>
                                <div class="requirement-item" id="req-number">
                                    <i class="bi bi-circle requirement-icon"></i>
                                    <span>Número (0-9)</span>
                                </div>
                                <div class="requirement-item" id="req-special">
                                    <i class="bi bi-circle requirement-icon"></i>
                                    <span>Carácter especial (!@#$%)</span>
                                </div>
                            </div>
                            <div class="requirements-status mt-3">
                                <div class="status-indicator" id="requirementsStatus">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Introduza uma palavra-passe para verificar</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Password Generator Row -->
                <div class="dashboard-row">
                    <div class="dashboard-grid grid-cols-3" style="grid-template-columns: 2fr 1fr;">
                        <!-- Password Generator -->
                        <div class="chart-wrapper">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title">Gerador de palavras-passe</h5>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="generatorLength" class="form-label">Comprimento</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="range" class="form-range" id="generatorLength" min="8" max="64"
                                                value="16">
                                            <span class="length-display" id="lengthDisplay">16</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="generator-options">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="includeUppercase"
                                                    checked>
                                                <label class="form-check-label" for="includeUppercase">Maiúsculas</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="includeLowercase"
                                                    checked>
                                                <label class="form-check-label" for="includeLowercase">Minúsculas</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="includeNumbers"
                                                    checked>
                                                <label class="form-check-label" for="includeNumbers">Números</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="includeSymbols"
                                                    checked>
                                                <label class="form-check-label" for="includeSymbols">Símbolos</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary mb-3" id="generatePassword">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Gerar palavra-passe
                                </button>
                                <div class="input-group">
                                    <input type="text" class="form-control font-monospace" id="generatedPassword"
                                        readonly placeholder="A palavra-passe gerada aparecerá aqui">
                                    <button class="btn btn-outline-secondary" type="button" id="copyPassword"
                                        aria-label="Copiar">
                                        <i aria-hidden="true" class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                                <small class="text-muted mt-2 d-block" id="generatedStrength">Clique em «Gerar palavra-passe»
                                    para ver o nível de segurança</small>
                            </div>
                        </div>

                        <!-- Security Tips -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            <div class="stats-card">
                                <div class="stats-card-label text-success">Boas práticas para palavras-passe</div>
                                <ul class="tip-list small">
                                    <li>Utilize pelo menos 12 caracteres</li>
                                    <li>Combine letras, números e símbolos</li>
                                    <li>Evite informações pessoais</li>
                                    <li>Utilize palavras-passe únicas em cada site</li>
                                    <li>Considere utilizar um gestor de palavras-passe</li>
                                </ul>
                            </div>

                            <div class="stats-card">
                                <div class="stats-card-label text-warning">Erros comuns</div>
                                <div class="pattern-examples">
                                    <div class="pattern-example small mb-2">
                                        <div class="pattern-bad">password123</div>
                                        <small class="text-muted">Dicionário e números</small>
                                    </div>
                                    <div class="pattern-example small mb-2">
                                        <div class="pattern-bad">qwerty</div>
                                        <small class="text-muted">Padrões do teclado</small>
                                    </div>
                                    <div class="pattern-example small">
                                        <div class="pattern-bad">john1990</div>
                                        <small class="text-muted">Nome e ano de nascimento</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Password Comparison Row -->
                <div class="dashboard-grid grid-cols-2">
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <h5 class="dashboard-card-title">Comparação de palavras-passe</h5>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="comparePassword1" class="form-label">Palavra-passe A</label>
                                    <div class="password-input-wrapper">
                                        <input type="password" class="form-control" id="comparePassword1"
                                            placeholder="Primeira palavra-passe" autocomplete="new-password">
                                        <button type="button" class="password-toggle" id="compareToggle1"
                                            aria-label="Ver">
                                            <i aria-hidden="true" class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <div class="comparison-result mt-2" id="compareResult1">
                                        <div class="strength-indicator"></div>
                                        <small class="strength-details"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="comparePassword2" class="form-label">Palavra-passe B</label>
                                    <div class="password-input-wrapper">
                                        <input type="password" class="form-control" id="comparePassword2"
                                            placeholder="Segunda palavra-passe" autocomplete="new-password">
                                        <button type="button" class="password-toggle" id="compareToggle2"
                                            aria-label="Ver">
                                            <i aria-hidden="true" class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <div class="comparison-result mt-2" id="compareResult2">
                                        <div class="strength-indicator"></div>
                                        <small class="strength-details"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="comparison-summary mt-3" id="comparisonSummary">
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Introduza uma palavra-passe em cada campo para comparar
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <h5 class="dashboard-card-title">Análise de segurança</h5>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="security-metrics">
                                <div class="metric-row">
                                    <div class="metric-item">
                                        <div class="metric-value" id="entropyValue">0</div>
                                        <div class="metric-label">Entropia (bits)</div>
                                    </div>
                                    <div class="metric-item">
                                        <div class="metric-value" id="crackTime">0s</div>
                                        <div class="metric-label">Tempo estimado para decifrar</div>
                                    </div>
                                </div>
                                <div class="security-recommendations mt-3" id="securityRecommendations">
                                    <div class="alert alert-info">
                                        <i class="bi bi-lightbulb me-2"></i>
                                        Introduza uma palavra-passe para ver a análise de segurança
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="dashboard-footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; 2026 sgSchool. Todos os direitos reservados.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">Criado com <i class="bi bi-heart-fill text-danger"></i> para a educação</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
        // Common passwords for checking
        const commonPasswords = [
            'password', '123456', 'password123', 'admin', 'qwerty', 'letmein',
            'welcome', 'monkey', '1234567890', 'dragon', 'princess', 'iloveyou'
        ];

        // Password strength calculation
        function calculatePasswordStrength(password) {
            let score = 0;
            let feedback = [];

            if (password.length === 0) {
                return { score: 0, level: 'none', text: 'Introduza uma palavra-passe', feedback: [] };
            }

            // Length scoring
            if (password.length >= 8) score += 20;
            if (password.length >= 12) score += 10;
            if (password.length >= 16) score += 10;

            // Character variety scoring
            if (/[a-z]/.test(password)) score += 10;
            if (/[A-Z]/.test(password)) score += 10;
            if (/[0-9]/.test(password)) score += 10;
            if (/[^A-Za-z0-9]/.test(password)) score += 15;

            // Pattern penalties
            if (/(.)\1{2,}/.test(password)) score -= 10;
            if (/123|abc|qwe|asd|zxc/i.test(password)) score -= 15;

            // Common password check
            if (commonPasswords.includes(password.toLowerCase())) {
                score -= 25;
                feedback.push('Evite palavras-passe comuns');
            }

            // Determine strength level
            let level, text;
            if (score < 30) {
                level = 'very-weak';
                text = 'Muito fraca';
            } else if (score < 50) {
                level = 'weak';
                text = 'Fraca';
            } else if (score < 70) {
                level = 'medium';
                text = 'Médio';
            } else if (score < 90) {
                level = 'strong';
                text = 'Forte';
            } else {
                level = 'very-strong';
                text = 'Muito forte';
            }

            return { score: Math.max(0, score), level, text, feedback };
        }

        // Update strength meter
        function updateStrengthMeter(password) {
            const result = calculatePasswordStrength(password);
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            const passwordScore = document.getElementById('passwordScore');
            const passwordLength = document.getElementById('passwordLength');

            strengthBar.className = 'strength-bar ' + result.level;
            strengthBar.style.width = result.score + '%';
            strengthText.textContent = result.text;
            passwordScore.textContent = result.score;
            passwordLength.textContent = password.length;

            // Update entropy and crack time
            const entropy = calculateEntropy(password);
            const crackTime = calculateCrackTime(password);
            document.getElementById('entropyValue').textContent = entropy.toFixed(1);
            document.getElementById('crackTime').textContent = crackTime;

            // Update security recommendations
            updateSecurityRecommendations(result, password);
        }

        // Calculate password entropy
        function calculateEntropy(password) {
            let charset = 0;
            if (/[a-z]/.test(password)) charset += 26;
            if (/[A-Z]/.test(password)) charset += 26;
            if (/[0-9]/.test(password)) charset += 10;
            if (/[^A-Za-z0-9]/.test(password)) charset += 32;
            return Math.log2(Math.pow(charset, password.length));
        }

        // Calculate crack time estimation
        function calculateCrackTime(password) {
            const entropy = calculateEntropy(password);
            const combinations = Math.pow(2, entropy);
            const guessesPerSecond = 1000000000; // 1 billion guesses per second
            const seconds = combinations / (2 * guessesPerSecond);

            if (seconds < 60)             return seconds.toFixed(0) + ' s';
            if (seconds < 3600) return (seconds / 60).toFixed(0) + ' min';
            if (seconds < 86400) return (seconds / 3600).toFixed(0) + ' h';
            if (seconds < 31536000) return (seconds / 86400).toFixed(0) + ' d';
            return (seconds / 31536000).toFixed(0) + ' a';
        }

        // Update security recommendations
        function updateSecurityRecommendations(result, password) {
            const container = document.getElementById('securityRecommendations');
            let recommendations = [];

            if (password.length < 12) recommendations.push('Utilize pelo menos 12 caracteres');
            if (!/[A-Z]/.test(password)) recommendations.push('Adicione letras maiúsculas');
            if (!/[a-z]/.test(password)) recommendations.push('Adicione letras minúsculas');
            if (!/[0-9]/.test(password)) recommendations.push('Adicione números');
            if (!/[^A-Za-z0-9]/.test(password)) recommendations.push('Adicione caracteres especiais');

            if (recommendations.length === 0) {
                container.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>A palavra-passe cumpre os requisitos de segurança!</div>';
            } else {
                const listItems = recommendations.map(rec => `<li>${rec}</li>`).join('');
                container.innerHTML = `<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>Recomendações:<ul class="mb-0 mt-2">${listItems}</ul></div>`;
            }
        }

        // Check requirements
        function checkRequirements(password) {
            const requirements = {
                'req-length': password.length >= 8,
                'req-uppercase': /[A-Z]/.test(password),
                'req-lowercase': /[a-z]/.test(password),
                'req-number': /[0-9]/.test(password),
                'req-special': /[^A-Za-z0-9]/.test(password)
            };

            let metCount = 0;
            Object.keys(requirements).forEach(req => {
                const element = document.getElementById(req);
                const icon = element.querySelector('.requirement-icon');

                if (requirements[req]) {
                    element.className = 'requirement-item requirement-met';
                    icon.className = 'bi bi-check-circle requirement-icon';
                    metCount++;
                } else {
                    element.className = 'requirement-item requirement-unmet';
                    icon.className = 'bi bi-x-circle requirement-icon';
                }
            });

            // Update overall status
            const statusEl = document.getElementById('requirementsStatus');
            const totalReq = Object.keys(requirements).length;

            if (password.length === 0) {
                statusEl.innerHTML = '<i class="bi bi-info-circle"></i><span>Introduza uma palavra-passe para verificar</span>';
                statusEl.parentElement.className = 'requirements-status mt-3 status-info';
            } else if (metCount === totalReq) {
                statusEl.innerHTML = '<i class="bi bi-check-circle"></i><span>Todos os requisitos foram cumpridos!</span>';
                statusEl.parentElement.className = 'requirements-status mt-3 status-success';
            } else {
                statusEl.innerHTML = `<i class="bi bi-exclamation-triangle"></i><span>${metCount}/${totalReq} requisitos cumpridos</span>`;
                statusEl.parentElement.className = 'requirements-status mt-3 status-warning';
            }
        }

        // Password generator
        function generatePassword() {
            const length = parseInt(document.getElementById('generatorLength').value, 10);
            const includeUpper = document.getElementById('includeUppercase').checked;
            const includeLower = document.getElementById('includeLowercase').checked;
            const includeNumbers = document.getElementById('includeNumbers').checked;
            const includeSymbols = document.getElementById('includeSymbols').checked;

            let chars = '';
            if (includeUpper) chars += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            if (includeLower) chars += 'abcdefghijklmnopqrstuvwxyz';
            if (includeNumbers) chars += '0123456789';
            if (includeSymbols) chars += '!@#$%^&*()_+-=[]{}|;:,.<>?';

            if (chars === '') {
                alert('Selecione pelo menos um tipo de carácter');
                return '';
            }

            let password = '';
            for (let i = 0; i < length; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return password;
        }

        // Password toggle functionality
        function setupPasswordToggle(inputId, toggleId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);

            if (toggle && input) {
                toggle.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.className = 'bi bi-eye-slash';
                    } else {
                        input.type = 'password';
                        icon.className = 'bi bi-eye';
                    }
                });
            }
        }

        // Initialize password toggles
        setupPasswordToggle('passwordTest', 'passwordToggle');
        setupPasswordToggle('comparePassword1', 'compareToggle1');
        setupPasswordToggle('comparePassword2', 'compareToggle2');

        // Main password input listener
        document.getElementById('passwordTest').addEventListener('input', function() {
            const password = this.value;
            updateStrengthMeter(password);
            checkRequirements(password);
        });

        // Password generator listeners
        document.getElementById('generatorLength').addEventListener('input', function() {
            document.getElementById('lengthDisplay').textContent = this.value;
        });

        document.getElementById('generatePassword').addEventListener('click', function() {
            const password = generatePassword();
            if (password) {
                document.getElementById('generatedPassword').value = password;
                const result = calculatePasswordStrength(password);
                document.getElementById('generatedStrength').textContent = `Segurança: ${result.text} (${result.score}/100)`;
            }
        });

        // Copy to clipboard
        document.getElementById('copyPassword').addEventListener('click', function() {
            const password = document.getElementById('generatedPassword').value;
            if (password) {
                navigator.clipboard.writeText(password).then(() => {
                    const icon = this.querySelector('i');
                    icon.className = 'bi bi-check';
                    setTimeout(() => icon.className = 'bi bi-clipboard', 2000);
                });
            }
        });

        // Password comparison
        function updateComparison() {
            const password1 = document.getElementById('comparePassword1').value;
            const password2 = document.getElementById('comparePassword2').value;
            const result1Element = document.getElementById('compareResult1');
            const result2Element = document.getElementById('compareResult2');

            if (password1) {
                const result1 = calculatePasswordStrength(password1);
                result1Element.querySelector('.strength-indicator').className = 'strength-indicator ' + result1.level;
                result1Element.querySelector('.strength-details').textContent = `${result1.text} (${result1.score}/100)`;
            }

            if (password2) {
                const result2 = calculatePasswordStrength(password2);
                result2Element.querySelector('.strength-indicator').className = 'strength-indicator ' + result2.level;
                result2Element.querySelector('.strength-details').textContent = `${result2.text} (${result2.score}/100)`;
            }

            // Update comparison summary
            if (password1 && password2) {
                const result1 = calculatePasswordStrength(password1);
                const result2 = calculatePasswordStrength(password2);
                const summary = document.getElementById('comparisonSummary');

                if (result1.score > result2.score) {
                    summary.innerHTML = `<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>A palavra-passe A é mais segura (${result1.score} contra ${result2.score})</div>`;
                } else if (result2.score > result1.score) {
                    summary.innerHTML = `<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>A palavra-passe B é mais segura (${result2.score} contra ${result1.score})</div>`;
                } else {
                    summary.innerHTML = `<div class="alert alert-warning"><i class="bi bi-info-circle me-2"></i>As duas palavras-passe têm o mesmo nível de segurança (${result1.score})</div>`;
                }
            }
        }

        document.getElementById('comparePassword1').addEventListener('input', updateComparison);
        document.getElementById('comparePassword2').addEventListener('input', updateComparison);

        // Generate initial password
        document.getElementById('generatePassword').click();
    });
    </script>

    <!-- Load JavaScript -->




@endsection
