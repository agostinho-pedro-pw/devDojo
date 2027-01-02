@extends('layouts._admin.main')

@section('title', 'Painel principal')

@section('language', 'pt-PT')

@section('head')
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/chart-runtime-BMJJQUfu.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/charts-layout-C732DjRu.css') }}">
    <style>
        .dashboard-grid.dashboard-stats-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }

        .dashboard-grid.dashboard-charts-grid,
        .dashboard-grid.dashboard-lists-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-stat-link {
            display: block;
            color: inherit;
            text-decoration: none;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .dashboard-stat-link:hover {
            color: inherit;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .dashboard-stat-link:focus-visible {
            outline: 3px solid #0d6efd;
            outline-offset: 3px;
        }

        .dashboard-charts-grid .chart-container-main {
            position: relative;
            height: 300px;
        }

        .course-performance-chart-scroll {
            max-height: 65vh;
            overflow: auto;
        }

        .course-performance-chart-scroll .chart-container-main {
            min-width: 480px;
        }

        @media (max-width: 991.98px) {
            .dashboard-grid.dashboard-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid.dashboard-charts-grid,
            .dashboard-grid.dashboard-lists-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 575.98px) {
            .dashboard-grid.dashboard-stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-content {
                padding: 16px;
            }

            .dashboard-charts-grid .chart-container-main {
                height: 240px;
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
                <div class="mb-4">
                    <h1 class="h3 fw-bold">Painel de Gestão Académica</h1>
                    <p class="text-muted mb-0">
                        Ano lectivo: {{ $currentAcademicYear?->designation ?? 'Sem dados' }}
                    </p>
                </div>

                <div class="dashboard-row">
                    <div class="dashboard-grid dashboard-stats-grid">
                        @php
                            // Permissões de acesso às listas de inscrições e matrículas.
                            $canViewEnrollmentLists = in_array(auth()->user()->role, ['admin', 'secretaria'], true);
                            // Permissão de acesso às listas de gestão.
                            $canViewManagementLists = auth()->user()->role === 'admin';

                            $statistics = [
                                // Cartão de inscrições.
                                [
                                    'label' => 'Total de inscrições',
                                    'value' => $totalEnrollments,
                                    'icon' => 'bi-person-plus',
                                    'color' => 'warning',
                                    'url' => $canViewEnrollmentLists
                                        ? route('enrollments.index')
                                        : null,
                                ],
                                // Cartão de matrículas.
                                [
                                    'label' => 'Matriculados',
                                    'value' => $totalRegistrations,
                                    'icon' => 'bi-people-fill',
                                    'color' => 'primary',
                                    'url' => $canViewEnrollmentLists
                                        ? route('registrations.index')
                                        : null,
                                ],
                                // Cartão de cursos.
                                [
                                    'label' => 'Cursos',
                                    'value' => $totalCourses,
                                    'icon' => 'bi-book-half',
                                    'color' => 'success',
                                    'url' => $canViewManagementLists ? route('courses.index') : null,
                                ],
                                // Cartão de turmas.
                                [
                                    'label' => 'Turmas',
                                    'value' => $totalSchoolClasses,
                                    'icon' => 'bi-award',
                                    'color' => 'info',
                                    'url' => $canViewManagementLists
                                        ? route('schoolClasses.index')
                                        : null,
                                ],
                                // Cartão de professores.
                                [
                                    'label' => 'Professores',
                                    'value' => $totalProfessors,
                                    'icon' => 'bi-person-badge',
                                    'color' => 'secondary',
                                    'url' => $canViewManagementLists
                                        ? route('professors.index')
                                        : null,
                                ],
                            ];
                        @endphp

                        @foreach ($statistics as $statistic)
                            @if ($statistic['url'])
                                <a href="{{ $statistic['url'] }}" class="dashboard-card dashboard-stat-link">
                            @else
                                <div class="dashboard-card">
                            @endif
                                <div class="dashboard-card-body text-center">
                                    <div class="mb-3">
                                        <div class="stat-icon-large bg-{{ $statistic['color'] }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                            style="width: 60px; height: 60px;">
                                            <i class="bi {{ $statistic['icon'] }} text-{{ $statistic['color'] }}" style="font-size: 24px;"></i>
                                        </div>
                                    </div>
                                    <div class="stat-value text-{{ $statistic['color'] }} fw-bold mb-1"
                                        style="font-size: 2rem;">
                                        {{ $statistic['label'] === 'Cursos' || $statistic['value'] > 0 ? $statistic['value'] : 'Sem dados' }}
                                    </div>
                                    <div class="stat-label text-muted">{{ $statistic['label'] }}</div>
                                </div>
                            @if ($statistic['url'])
                                </a>
                            @else
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="dashboard-row">
                    <div class="dashboard-grid dashboard-charts-grid">
                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title mb-0">Desempenho dos cursos</h5>
                            </div>
                            <div class="dashboard-card-body">
                                @if (count($coursePerformanceData['labels']) > 0)
                                    <div class="course-performance-chart-scroll">
                                        <div class="chart-container-main"
                                            style="height: {{ max(240, count($coursePerformanceData['labels']) * 48) }}px;">
                                            <canvas id="coursePerformanceChart"></canvas>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Sem dados</p>
                                @endif
                            </div>
                        </div>

                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title mb-0">Progresso dos alunos</h5>
                            </div>
                            <div class="dashboard-card-body">
                                @if ($studentProgressData['hasData'])
                                    <div class="chart-container-main">
                                        <canvas id="studentProgressChart"></canvas>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Sem dados</p>
                                @endif
                            </div>
                        </div>

                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <div>
                                    <h5 class="dashboard-card-title mb-0">Cursos com mais adesão</h5>
                                    <p class="text-muted small mb-0">Candidaturas por curso</p>
                                </div>
                            </div>
                            <div class="dashboard-card-body">
                                @if (count($applicationsByCourseData['labels']) > 0)
                                    <div class="chart-container-main">
                                        <canvas id="applicationsByCourseChart"></canvas>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Sem dados</p>
                                @endif
                            </div>
                        </div>

                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title mb-0">Alunos por classe</h5>
                            </div>
                            <div class="dashboard-card-body">
                                @if (count($registrationsByClassData['labels']) > 0)
                                    <div class="chart-container-main">
                                        <canvas id="registrationsByClassChart"></canvas>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Sem dados</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="dashboard-row">
                    <div class="dashboard-grid dashboard-lists-grid">
                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title mb-0">Últimas 5 candidaturas</h5>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="list-group list-group-flush">
                                    @forelse ($recentEnrollments as $enrollment)
                                        <div
                                            class="list-group-item d-flex align-items-center justify-content-between gap-3 px-0 py-3">
                                            <div class="min-w-0">
                                                <h6 class="mb-1 text-break">{{ $enrollment['name'] }}</h6>
                                                <small class="text-muted">{{ $enrollment['code'] }} ·
                                                    {{ $enrollment['course'] }}</small>
                                                <div class="small text-muted">{{ $enrollment['createdAt'] }}</div>
                                            </div>
                                            <span
                                                class="badge bg-{{ $enrollment['statusClass'] }} text-nowrap">{{ $enrollment['status'] }}</span>
                                        </div>
                                    @empty
                                        <p class="text-muted mb-0">Sem dados</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title mb-0">Turmas quase cheias</h5>
                            </div>
                            <div class="dashboard-card-body">
                                @forelse ($nearlyFullClasses as $schoolClass)
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                            <div>
                                                <h6 class="mb-1">{{ $schoolClass['name'] }}</h6>
                                                <small class="text-muted">{{ $schoolClass['course'] }} ·
                                                    {{ $schoolClass['room'] }}</small>
                                            </div>
                                            <span
                                                class="small text-nowrap">{{ $schoolClass['registrations'] }}/{{ $schoolClass['capacity'] }}</span>
                                        </div>
                                        <div class="progress" role="progressbar" aria-label="Ocupação da turma"
                                            aria-valuenow="{{ $schoolClass['occupancyPercentage'] }}" aria-valuemin="0"
                                            aria-valuemax="100">
                                            <div class="progress-bar bg-warning"
                                                style="width: {{ $schoolClass['occupancyPercentage'] }}%"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">Sem dados</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title mb-0">Candidaturas e pagamentos pendentes</h5>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="row g-4">
                                    <div class="col-12 col-xl-6">
                                        <h6 class="d-flex justify-content-between align-items-center mb-2">
                                            Candidaturas
                                            <span class="badge bg-warning text-dark">{{ $pendingEnrollmentCount }}</span>
                                        </h6>
                                        <div class="list-group list-group-flush">
                                            @forelse ($pendingEnrollments as $enrollment)
                                                <div class="list-group-item px-0 py-2">
                                                    <div class="fw-semibold">{{ $enrollment['name'] }}</div>
                                                    <small class="text-muted">{{ $enrollment['code'] }} ·
                                                        {{ $enrollment['course'] }}</small>
                                                </div>
                                            @empty
                                                <p class="text-muted mb-0">Sem dados</p>
                                            @endforelse
                                        </div>
                                    </div>

                                    <div class="col-12 col-xl-6">
                                        <h6 class="d-flex justify-content-between align-items-center mb-2">
                                            Pagamentos
                                            <span class="badge bg-warning text-dark">{{ $pendingPaymentCount }}</span>
                                        </h6>
                                        <div class="list-group list-group-flush">
                                            @forelse ($pendingPayments as $payment)
                                                <div
                                                    class="list-group-item d-flex justify-content-between align-items-start gap-2 px-0 py-2">
                                                    <div>
                                                        <div class="fw-semibold">{{ $payment['name'] }}</div>
                                                        <small class="text-muted">{{ $payment['code'] }} ·
                                                            {{ $payment['course'] }}</small>
                                                    </div>
                                                    <span
                                                        class="badge bg-{{ $payment['status']['class'] }} text-nowrap">{{ $payment['status']['label'] }}</span>
                                                </div>
                                            @empty
                                                <p class="text-muted mb-0">Sem dados</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dashboard-card">
                            <div class="dashboard-card-header">
                                <h5 class="dashboard-card-title mb-0">Alunos por género</h5>
                            </div>
                            <div class="dashboard-card-body">
                                <div class="list-group list-group-flush">
                                    @forelse ($registrationsByGender as $genderCount)
                                        <div
                                            class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                            <span>{{ $genderCount['gender'] }}</span>
                                            <strong>{{ $genderCount['total'] }}</strong>
                                        </div>
                                    @empty
                                        <p class="text-muted mb-0">Sem dados</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </main>

        @include('layouts._admin.footer')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const coursePerformanceData = {
                labels: {{ Illuminate\Support\Js::from($coursePerformanceData['labels']) }},
                values: {{ Illuminate\Support\Js::from($coursePerformanceData['values']) }},
                hasScores: {{ Illuminate\Support\Js::from($coursePerformanceData['hasScores']) }}
            };
            const studentProgressData = {
                labels: {{ Illuminate\Support\Js::from($studentProgressData['labels']) }},
                values: {{ Illuminate\Support\Js::from($studentProgressData['values']) }}
            };
            const applicationsByCourseData = {
                labels: {{ Illuminate\Support\Js::from($applicationsByCourseData['labels']) }},
                values: {{ Illuminate\Support\Js::from($applicationsByCourseData['values']) }}
            };
            const registrationsByClassData = {
                labels: {{ Illuminate\Support\Js::from($registrationsByClassData['labels']) }},
                values: {{ Illuminate\Support\Js::from($registrationsByClassData['values']) }}
            };

            if (document.getElementById('coursePerformanceChart')) {
                new Chart(document.getElementById('coursePerformanceChart'), {
                    type: 'bar',
                    data: {
                        labels: coursePerformanceData.labels,
                        datasets: [{
                            label: 'Média das notas',
                            data: coursePerformanceData.values,
                            backgroundColor: 'rgba(25, 135, 84, 0.75)',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const average = Number(context.raw).toLocaleString('pt-PT', {
                                            maximumFractionDigits: 2
                                        });
                                        const status = coursePerformanceData.hasScores[context.dataIndex] ?
                                            '' : ' (Sem notas)';

                                        return `Média das notas: ${average}${status}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                ticks: {
                                    autoSkip: false,
                                    callback: function(value, index) {
                                        const label = this.getLabelForValue(value);

                                        return coursePerformanceData.hasScores[index] ? label : [label, 'Sem notas'];
                                    }
                                }
                            },
                            x: {
                                beginAtZero: true,
                                max: 20,
                                title: {
                                    display: true,
                                    text: 'Média (0–20)'
                                }
                            }
                        }
                    }
                });
            }

            if (document.getElementById('studentProgressChart')) {
                new Chart(document.getElementById('studentProgressChart'), {
                    type: 'line',
                    data: {
                        labels: studentProgressData.labels,
                        datasets: [{
                            label: 'Média das notas',
                            data: studentProgressData.values,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.12)',
                            tension: 0.35,
                            fill: true,
                            spanGaps: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 20,
                                title: {
                                    display: true,
                                    text: 'Média (0–20)'
                                }
                            }
                        }
                    }
                });
            }

            if (document.getElementById('applicationsByCourseChart')) {
                const courseColors = ['#4361EE', '#10B981', '#F59E0B', '#8B5CF6', '#EF4444', '#6B7280'];

                new Chart(document.getElementById('applicationsByCourseChart'), {
                    type: 'doughnut',
                    data: {
                        labels: applicationsByCourseData.labels,
                        datasets: [{
                            data: applicationsByCourseData.values,
                            backgroundColor: applicationsByCourseData.labels.map((_, index) =>
                                courseColors[index % courseColors.length]
                            ),
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: window.matchMedia('(max-width: 575.98px)').matches ? 'bottom' : 'right',
                                labels: {
                                    padding: 10,
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((sum, value) => sum + value, 0);
                                        const percentage = total > 0 ? (context.parsed / total * 100).toFixed(1) : '0.0';

                                        return `${context.label}: ${context.parsed} candidaturas (${percentage}%)`;
                                    }
                                }
                            }
                        },
                        onResize: function(chart) {
                            // A legenda fica em baixo no telemóvel e ao lado nos restantes ecrãs.
                            const position = window.matchMedia('(max-width: 575.98px)').matches ? 'bottom' : 'right';

                            if (chart.options.plugins.legend.position !== position) {
                                chart.options.plugins.legend.position = position;
                                chart.update('none');
                            }
                        }
                    }
                });
            }

            if (document.getElementById('registrationsByClassChart')) {
                new Chart(document.getElementById('registrationsByClassChart'), {
                    type: 'bar',
                    data: {
                        labels: registrationsByClassData.labels,
                        datasets: [{
                            label: 'Alunos matriculados',
                            data: registrationsByClassData.values,
                            backgroundColor: 'rgba(13, 110, 253, 0.75)',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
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
            }
        });
    </script>
@endsection
