@extends('layouts._admin.main')

@section('title', 'Correio - Painel sgSchool')

@section('language', 'en')

@section('head')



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
        .mailbox-sidebar a.active {
            font-weight: 500;
            color: var(--bs-primary) !important
        }

        .mailbox-sidebar a:hover {
            color: var(--bs-primary) !important
        }

        .list-group-item-action:hover {
            background-color: #f8f9fa
        }

        .list-group-item.unread {
            background-color: #f0f8ff
        }
    </style>
@endsection

@section('content')

    <!-- Skip to main content for accessibility -->
    <a href="#main-content" class="visually-hidden-focusable">Saltar para o conte?do principal</a>

    <!-- Required DOM elements for dashboard.js -->
    <div class="search-backdrop" id="searchBackdrop"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <!-- Sidebar -->
    @include('layouts._admin.sidebar')
    <!-- Main Content Wrapper -->
    <div class="main-wrapper" id="mainWrapper">
        <!-- Header -->
        @include('layouts._admin.header')

        <!-- Main Content -->
        <main class="dashboard-content" id="main-content">
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="mb-4">
                    <h1 class="h3 font-bold">Correio</h1>
                    <p class="text-muted text-sm">Faça a gestão das suas mensagens e comunica??es</p>
                </div>

                <!-- Mailbox Layout -->
                <div class="row g-3">
                    <!-- Sidebar -->
                    <div class="col-lg-3">
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                <a href="mailbox-compose.html" class="btn btn-primary w-100 mb-3">
                                    <i class="bi bi-pencil-square me-2"></i>Compor
                                </a>

                                <div class="mailbox-sidebar">
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <a href="mailbox.html"
                                                class="d-flex align-items-center text-decoration-none text-dark active">
                                                <i class="bi bi-inbox-fill me-2"></i>
                                                <span>Caixa de entrada</span>
                                                <span class="badge bg-primary ms-auto">12</span>
                                            </a>
                                        </li>
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <i class="bi bi-send me-2"></i>
                                                <span>Enviados</span>
                                            </a>
                                        </li>
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <i class="bi bi-file-earmark-text me-2"></i>
                                                <span>Rascunhos</span>
                                                <span class="badge bg-secondary ms-auto">3</span>
                                            </a>
                                        </li>
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <i class="bi bi-star me-2"></i>
                                                <span>Importantee</span>
                                            </a>
                                        </li>
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <i class="bi bi-trash me-2"></i>
                                                <span>Lixo</span>
                                            </a>
                                        </li>
                                    </ul>

                                    <hr>

                                    <h6 class="text-muted text-uppercase small mb-3">Etiquetas</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <span class="badge rounded-circle bg-success me-2"
                                                    style="width: 10px; height: 10px;"></span>
                                                <span>Académico</span>
                                            </a>
                                        </li>
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <span class="badge rounded-circle bg-warning me-2"
                                                    style="width: 10px; height: 10px;"></span>
                                                <span>Administrativo</span>
                                            </a>
                                        </li>
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <span class="badge rounded-circle bg-info me-2"
                                                    style="width: 10px; height: 10px;"></span>
                                                <span>Estudantes</span>
                                            </a>
                                        </li>
                                        <li class="mb-2">
                                            <a href="#"
                                                class="d-flex align-items-center text-decoration-none text-muted">
                                                <span class="badge rounded-circle bg-danger me-2"
                                                    style="width: 10px; height: 10px;"></span>
                                                <span>Urgente</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mail List -->
                    <div class="col-lg-9">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white border-bottom p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                        </div>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                aria-label="Arquivo">
                                                <i aria-hidden="true" class="bi bi-archive"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                aria-label="Alerta">
                                                <i aria-hidden="true" class="bi bi-exclamation-octagon"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                aria-label="Excluir">
                                                <i aria-hidden="true" class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown ms-2">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                type="button" data-bs-toggle="dropdown">
                                                Mais
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#">Marcar como lida</a></li>
                                                <li><a class="dropdown-item" href="#">Marcar como não lida</a></li>
                                                <li><a class="dropdown-item" href="#">Marcar com estrela</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            aria-label="Atualizar">
                                            <i aria-hidden="true" class="bi bi-arrow-clockwise"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-0">
                                <!-- Mail Items -->
                                <div class="list-group list-group-flush">
                                    <!-- Mail Item 1 -->
                                    <div class="list-group-item d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="checkbox" aria-label="Selecionar mensagem">
                                        </div>
                                        <a href="mailbox-view.html"
                                            class="list-group-item-action d-flex align-items-center flex-grow-1 text-decoration-none text-reset">
                                            <div class="flex-shrink-0 me-3">
                                                <img src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=10b981&color=fff"
                                                    alt="Avatar" class="rounded-circle" width="40" height="40"
                                                    loading="lazy" decoding="async">
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1">Sarah Johnson <span
                                                                class="badge bg-success ms-2">Académico</span></h6>
                                                        <p class="mb-1 text-dark">Curso Horário Atualizar - Fall Semestre
                                                            2024</p>
                                                        <p class="mb-0 text-muted small">Dear Corpo docente, Please note o
                                                            updated curso schedule para o upcoming fall semester...
                                                        </p>
                                                    </div>
                                                    <div class="text-end">
                                                        <small class="text-muted">10:30 AM</small>
                                                        <div class="mt-1">
                                                            <i class="bi bi-star text-warning"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Mail Item 2 -->
                                    <div class="list-group-item d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="checkbox" aria-label="Selecionar mensagem">
                                        </div>
                                        <a href="mailbox-view.html"
                                            class="list-group-item-action d-flex align-items-center flex-grow-1 text-decoration-none text-reset">
                                            <div class="flex-shrink-0 me-3">
                                                <img src="https://ui-avatars.com/api/?name=Mike+Chen&background=6366f1&color=fff"
                                                    alt="Avatar" class="rounded-circle" width="40" height="40"
                                                    loading="lazy" decoding="async">
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1 fw-bold">Mike Chen <span
                                                                class="badge bg-danger ms-2">Urgente</span></h6>
                                                        <p class="mb-1 text-dark fw-bold">Corpo docente Meeting - Urgentee
                                                            Atualizar</p>
                                                        <p class="mb-0 text-muted small">Parados faculty members are
                                                            requested to attend o emergency meeting scheduled para...
                                                        </p>
                                                    </div>
                                                    <div class="text-end">
                                                        <small class="text-muted">9:15 AM</small>
                                                        <div class="mt-1">
                                                            <span class="badge bg-primary rounded-circle"
                                                                style="width: 8px; height: 8px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Mail Item 3 -->
                                    <div class="list-group-item d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="checkbox" aria-label="Selecionar mensagem">
                                        </div>
                                        <a href="mailbox-view.html"
                                            class="list-group-item-action d-flex align-items-center flex-grow-1 text-decoration-none text-reset">
                                            <div class="flex-shrink-0 me-3">
                                                <img src="https://ui-avatars.com/api/?name=Emily+Davis&background=f59e0b&color=fff"
                                                    alt="Avatar" class="rounded-circle" width="40" height="40"
                                                    loading="lazy" decoding="async">
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1">Emily Davis <span
                                                                class="badge bg-warning ms-2">Administrativo</span></h6>
                                                        <p class="mb-1 text-dark">Budget Allocation para Research
                                                            Departamento</p>
                                                        <p class="mb-0 text-muted small">Analise o attached
                                                            budget proposal para o upcoming fiscal year...</p>
                                                    </div>
                                                    <div class="text-end">
                                                        <small class="text-muted">Ontem</small>
                                                        <div class="mt-1">
                                                            <i class="bi bi-paperclip"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Mail Item 4 -->
                                    <div class="list-group-item d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="checkbox" aria-label="Selecionar mensagem">
                                        </div>
                                        <a href="mailbox-view.html"
                                            class="list-group-item-action d-flex align-items-center flex-grow-1 text-decoration-none text-reset">
                                            <div class="flex-shrink-0 me-3">
                                                <img src="https://ui-avatars.com/api/?name=John+Smith&background=8b5cf6&color=fff"
                                                    alt="Avatar" class="rounded-circle" width="40" height="40"
                                                    loading="lazy" decoding="async">
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1">John Smith <span
                                                                class="badge bg-info ms-2">Estudantes</span></h6>
                                                        <p class="mb-1 text-dark">Ata da reuni?o do conselho de estudantes</p>
                                                        <p class="mb-0 text-muted small">Anexared are o minutes de
                                                            yesterday's estudante council meeting...</p>
                                                    </div>
                                                    <div class="text-end">
                                                        <small class="text-muted">Há 2 dias</small>
                                                        <div class="mt-1">
                                                            <i class="bi bi-paperclip"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- Mail Item 5 -->
                                    <div class="list-group-item d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="checkbox" aria-label="Selecionar mensagem">
                                        </div>
                                        <a href="mailbox-view.html"
                                            class="list-group-item-action d-flex align-items-center flex-grow-1 text-decoration-none text-reset">
                                            <div class="flex-shrink-0 me-3">
                                                <img src="https://ui-avatars.com/api/?name=Lisa+Anderson&background=ec4899&color=fff"
                                                    alt="Avatar" class="rounded-circle" width="40" height="40"
                                                    loading="lazy" decoding="async">
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1">Lisa Anderson</h6>
                                                        <p class="mb-1 text-dark">Atualiza??o dos recursos da biblioteca</p>
                                                        <p class="mb-0 text-muted small">New digital resources are now
                                                            available in o biblioteca database...</p>
                                                    </div>
                                                    <div class="text-end">
                                                        <small class="text-muted">Há 3 dias</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Pagination -->
                            <div class="card-footer bg-white border-top p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">A mostrar 1–5 de 12 mensagens</span>
                                    <nav aria-label="Paginação do correio">
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" aria-label="Anterior"><i
                                                        aria-hidden="true" class="bi bi-chevron-left"></i></a>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Seguinte"><i aria-hidden="true"
                                                        class="bi bi-chevron-right"></i></a>
                                            </li>
                                        </ul>
                                    </nav>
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
                        <p class="mb-0">Desenvolvido <i class="bi bi-heart-fill text-danger"></i> para a educação</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
    // Select all checkbox functionality
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.list-group-item .form-check-input');

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
        });
    }

    // Individual checkbox click handling
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
});
    </script>


    <!-- Load JavaScript -->




@endsection
