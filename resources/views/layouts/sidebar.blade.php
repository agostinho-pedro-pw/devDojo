<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <h5 class="d-flex align-items-center gap-2 mb-0">
                {{--Icone do projecto, com um fav-icon
                <i class="bi bi-mortarboard-fill"></i>
                sgSchool--}}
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
                {{--<li class="nav-item">
                    <a class="nav-link has-submenu active" href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#dashboardSubmenu" aria-expanded="true">
                        <i class="bi bi-speedometer2"></i>
                        <span>Painel</span>
                        /a>--}}
                        <ul id="dashboardSubmenu" class="submenu collapse show list-unstyled">
                            <li><a class="nav-link active" href="{{ route('dashboard') }}">Painel </a></li>{{--
                            <li><a class="nav-link " href="{{ route('dashboard-1')  }}">Painel v.2</a></li>
                            <li><a class="nav-link " href="{{ route('dashboard-2')}}">Painel v.3</a></li>
                            <li><a class="nav-link " href="{{ route('analytics')}}">Análises</a></li>
                            <li><a class="nav-link " href="{{ route('widgets') }}">Widgets</a></li>
                        </ul>--}}
                </li>
                <li class="nav-item">{{--
                    <a class="nav-link " href="{{ route('eventos') }}">
                        <i class="bi bi-calendar-event"></i>
                        <span>Eventos</span>
                    </a>--}}
                </li>
            </ul>
        </div>

        <div class="menu-section">
            <div class="menu-section-title">Académico</div>
            <ul class="nav flex-column">
                <li class="nav-item">{{--
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#professorsSubmenu" aria-expanded="false">
                        <i class="bi bi-person-badge"></i>
                        <span>Professores</span>
                    </a>--}}
                    {{--
                    <ul id="professorsSubmenu" class="submenu collapse  list-unstyled">
                        <li><a class="nav-link " href="{{ route('all-professors') }}">Todos os Professores</a></li>
                        <li><a class="nav-link " href="{{ route('add-professors') }}">Adicionar Professor</a></li>
                        <li><a class="nav-link " href="{{ route('edit-professors') }}">Editar Professor</a></li>
                        <li><a class="nav-link " href="{{ route('profile-professors')}}">Perfil do Professor</a>
                        </li>
                    </ul>--}}
                </li>
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#enrollmentsSubmenu" aria-expanded="false">
                        <i class="bi bi-card-checklist"></i>
                        <span>Inscrição</span>
                    </a>
                    <ul id="enrollmentsSubmenu" class="submenu collapse list-unstyled">
                        <li><a class="nav-link " href="{{ route('enrollments.create') }}">Fazer inscrição</a></li>
                        <li><a class="nav-link " href="{{ route('enrollments.index') }}">Listar inscrições</a></li>
                    </ul>
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#coursesSubmenu" aria-expanded="false">
                        <i class="bi bi-book"></i>
                        <span>Cursos</span>
                    </a>
                    <ul id="coursesSubmenu" class="submenu collapse  list-unstyled">
                        <li><a class="nav-link " href="{{ route('courses.create') }}">Adicionar Curso</a></li>
                        <li><a class="nav-link " href="{{ route('courses.index') }}">Listar Cursos</a></li>
                    </ul>
                </li>
                </li>
                {{--
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#schoolClassesSubmenu" aria-expanded="false">
                        <i class="bi bi-mortarboard"></i>
                        <span>Turmas</span>
                    </a>
                    <ul id="schoolClassesSubmenu" class="submenu collapse list-unstyled">
                        <li><a class="nav-link " href="{{ route('schoolClasses.create') }}">Adicionar Turma</a></li>
                        <li><a class="nav-link " href="{{ route('schoolClasses.index') }}">Listar Turmas</a></li>
                    </ul>
                </li>--}}

                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#roomsSubmenu" aria-expanded="false">
                        <i class="bi bi-door-open"></i>
                        <span>Salas</span>
                    </a>
                    <ul id="roomsSubmenu" class="submenu collapse list-unstyled">
                        <li><a class="nav-link " href="{{ route('rooms.create') }}">Adicionar Sala</a></li>
                        <li><a class="nav-link " href="{{ route('rooms.index') }}">Listar Salas</a></li>
                    </ul>
                </li>
                {{--Oque eu acho que é opcional--}}
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#librarySubmenu" aria-expanded="false">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Classe</span>
                    </a>
                    <ul id="librarySubmenu" class="submenu collapse  list-unstyled">
                        <li><a class="nav-link " href="{{ route('classes.create')}}">Adicionar Classe</a></li>
                        <li><a class="nav-link " href="{{ route('classes.index')}}">Listar Classes</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#academicYearsSubmenu" aria-expanded="false">
                        <i class="bi bi-calendar-range"></i>
                        <span>Anos Letivos</span>
                    </a>
                    <ul id="academicYearsSubmenu" class="submenu collapse list-unstyled">
                        <li><a class="nav-link " href="{{ route('academicYears.create') }}">Adicionar Ano Letivo</a>
                        </li>
                        <li><a class="nav-link " href="{{ route('academicYears.index') }}">Listar Anos Letivos</a></li>
                    </ul>
                </li>
                {{-- Departamentos: entra no grupo Académico --}}
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#departmentsSubmenu" aria-expanded="false">
                        <i class="bi bi-building"></i>
                        <span>Departamentos</span>
                    </a>
                    <ul id="departmentsSubmenu" class="submenu collapse list-unstyled">
                        <li><a class="nav-link " href="{{ route('departments.create') }}">Adicionar Departamento</a>
                        </li>
                        <li><a class="nav-link " href="{{ route('departments.index') }}">Listar Departamentos</a></li>
                    </ul>
                </li>{{--
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#studentsSubmenu" aria-expanded="false">
                        <i class="bi bi-people"></i>
                        <span>Matrícula</span>
                    </a>
                    <ul id="studentsSubmenu" class="submenu collapse  list-unstyled">
                        <li><a class="nav-link " href="{{ route('add-students') }}">Adicionar matrícula</a></li>
                        <li><a class="nav-link " href="{{ route('all-students') }}">Listar matrículas</a></li>
                    </ul>
                </li>--}}
            </ul>
        </div>{{--
        <div class="menu-section">
            <div class="menu-section-title">Comunicação</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link has-submenu " href="javascript:void(0)" data-bs-toggle="collapse"
                        data-bs-target="#mailboxSubmenu" aria-expanded="false">
                        <i class="bi bi-envelope"></i>
                        <span>Caixa de Correio</span>
                    </a>
                    <ul id="mailboxSubmenu" class="submenu collapse  list-unstyled">
                        <li><a class="nav-link " href="{{ route('mailbox') }}">Caixa de Entrada</a></li>
                        <li><a class="nav-link " href="{{ route('mailbox-compose') }}">Escrever</a></li>
                        <li><a class="nav-link " href="{{ route('mailbox-view') }}">Ver Mensagem</a></li>
                    </ul>
                </li>
            </ul>
        </div>--}}
    </nav>
</aside>