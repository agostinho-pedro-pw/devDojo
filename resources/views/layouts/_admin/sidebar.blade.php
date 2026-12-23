<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <h5 class="d-flex align-items-center gap-2 mb-0">
                {{-- Ícone do projecto, com um fav-icon
                <i class="bi bi-mortarboard-fill"></i>
                sgSchool --}}
            </h5>

            <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Fechar barra lateral">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <nav class="sidebar-nav" aria-label="Navegação principal">

        {{-- Secção principal --}}
        <div class="menu-section">
            <div class="menu-section-title">Administrativo</div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Painel Principal</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('homePage') ? 'active' : '' }}"
                        href="{{ route('homePage') }}">
                        <i class="bi bi-pencil-square"></i>
                        <span>Portal de inscrição</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Gestão académica --}}
        <div class="menu-section">
            <div class="menu-section-title">Gestão Académica</div>

            {{-- Nas páginas de detalhes e edição, o item de listagem representa a secção actual. --}}
            <ul class="nav flex-column">

                {{--
                <li class="nav-item">
                    <a class="nav-link has-submenu" href="javascript:void(0)"
                        data-bs-toggle="collapse" data-bs-target="#professorsSubmenu"
                        aria-expanded="false">
                        <i class="bi bi-person-badge"></i>
                        <span>Professores</span>
                    </a>

                    <ul id="professorsSubmenu" class="submenu collapse list-unstyled">
                        <li>
                            <a class="nav-link" href="{{ route('all-professors') }}">
                                Todos os Professores
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ route('add-professors') }}">
                                Adicionar Professor
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ route('edit-professors') }}">
                                Editar Professor
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ route('profile-professors') }}">
                                Perfil do Professor
                            </a>
                        </li>
                    </ul>
                </li>
                --}}

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('enrollments.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#enrollmentsSubmenu"
                        aria-expanded="{{ request()->routeIs('enrollments.*') ? 'true' : 'false' }}">
                        <i class="bi bi-card-checklist"></i>
                        <span>Inscrição</span>
                    </a>

                    <ul id="enrollmentsSubmenu"
                        class="submenu collapse {{ request()->routeIs('enrollments.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('enrollments.create') ? 'active' : '' }}"
                                href="{{ route('enrollments.create') }}">
                                Fazer inscrição
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('enrollments.index', 'enrollments.show', 'enrollments.edit', 'enrollments.downloadReceipt') ? 'active' : '' }}"
                                href="{{ route('enrollments.index') }}">
                                Listar inscrições
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#coursesSubmenu"
                        aria-expanded="{{ request()->routeIs('courses.*') ? 'true' : 'false' }}">
                        <i class="bi bi-book"></i>
                        <span>Cursos</span>
                    </a>

                    <ul id="coursesSubmenu"
                        class="submenu collapse {{ request()->routeIs('courses.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('courses.create') ? 'active' : '' }}"
                                href="{{ route('courses.create') }}">
                                Adicionar Curso
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('courses.index', 'courses.show', 'courses.edit') ? 'active' : '' }}"
                                href="{{ route('courses.index') }}">
                                Listar Cursos
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('subjects.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#subjectsSubmenu"
                        aria-expanded="{{ request()->routeIs('subjects.*') ? 'true' : 'false' }}">
                        <i class="bi bi-journal-text"></i>
                        <span>Disciplinas</span>
                    </a>

                    <ul id="subjectsSubmenu"
                        class="submenu collapse {{ request()->routeIs('subjects.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('subjects.create') ? 'active' : '' }}"
                                href="{{ route('subjects.create') }}">Adicionar Disciplina</a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('subjects.index', 'subjects.show', 'subjects.edit') ? 'active' : '' }}"
                                href="{{ route('subjects.index') }}">Listar Disciplinas</a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('professors.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#professorsSubmenu"
                        aria-expanded="{{ request()->routeIs('professors.*') ? 'true' : 'false' }}">
                        <i class="bi bi-person-badge"></i>
                        <span>Professores</span>
                    </a>

                    <ul id="professorsSubmenu"
                        class="submenu collapse {{ request()->routeIs('professors.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('professors.create') ? 'active' : '' }}"
                                href="{{ route('professors.create') }}">Adicionar Professor</a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('professors.index', 'professors.show', 'professors.edit') ? 'active' : '' }}"
                                href="{{ route('professors.index') }}">Listar Professores</a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('schoolClasses.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#schoolClassesSubmenu"
                        aria-expanded="{{ request()->routeIs('schoolClasses.*') ? 'true' : 'false' }}">
                        <i class="bi bi-mortarboard"></i>
                        <span>Turmas</span>
                    </a>

                    <ul id="schoolClassesSubmenu"
                        class="submenu collapse {{ request()->routeIs('schoolClasses.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('schoolClasses.create') ? 'active' : '' }}"
                                href="{{ route('schoolClasses.create') }}">
                                Adicionar Turma
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('schoolClasses.index', 'schoolClasses.show', 'schoolClasses.edit') ? 'active' : '' }}"
                                href="{{ route('schoolClasses.index') }}">
                                Listar Turmas
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('rooms.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#roomsSubmenu"
                        aria-expanded="{{ request()->routeIs('rooms.*') ? 'true' : 'false' }}">
                        <i class="bi bi-door-open"></i>
                        <span>Salas</span>
                    </a>

                    <ul id="roomsSubmenu"
                        class="submenu collapse {{ request()->routeIs('rooms.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('rooms.create') ? 'active' : '' }}"
                                href="{{ route('rooms.create') }}">
                                Adicionar Sala
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('rooms.index', 'rooms.show', 'rooms.edit') ? 'active' : '' }}"
                                href="{{ route('rooms.index') }}">
                                Listar Salas
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- O que eu acho que é opcional --}}
                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('classes.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#librarySubmenu"
                        aria-expanded="{{ request()->routeIs('classes.*') ? 'true' : 'false' }}">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Classe</span>
                    </a>

                    <ul id="librarySubmenu"
                        class="submenu collapse {{ request()->routeIs('classes.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('classes.create') ? 'active' : '' }}"
                                href="{{ route('classes.create') }}">
                                Adicionar Classe
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('classes.index', 'classes.show', 'classes.edit') ? 'active' : '' }}"
                                href="{{ route('classes.index') }}">
                                Listar Classes
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('academicYears.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#academicYearsSubmenu"
                        aria-expanded="{{ request()->routeIs('academicYears.*') ? 'true' : 'false' }}">
                        <i class="bi bi-calendar-range"></i>
                        <span>Anos Letivos</span>
                    </a>

                    <ul id="academicYearsSubmenu"
                        class="submenu collapse {{ request()->routeIs('academicYears.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('academicYears.create') ? 'active' : '' }}"
                                href="{{ route('academicYears.create') }}">
                                Adicionar Ano Letivo
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('academicYears.index', 'academicYears.show', 'academicYears.edit') ? 'active' : '' }}"
                                href="{{ route('academicYears.index') }}">
                                Listar Anos Letivos
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('registrations.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#studentsSubmenu"
                        aria-expanded="{{ request()->routeIs('registrations.*') ? 'true' : 'false' }}">
                        <i class="bi bi-people"></i>
                        <span>Matrícula</span>
                    </a>

                    <ul id="studentsSubmenu"
                        class="submenu collapse {{ request()->routeIs('registrations.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('registrations.create') ? 'active' : '' }}"
                                href="{{ route('registrations.create') }}">
                                Adicionar matrícula
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('registrations.index', 'registrations.show', 'registrations.edit') ? 'active' : '' }}"
                                href="{{ route('registrations.index') }}">
                                Listar matrículas
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>

        {{-- Secção financeira --}}
        <div class="menu-section">
            <div class="menu-section-title">Secção financeira</div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}"
                        href="{{ route('payments.index') }}">
                        <i class="bi bi-cash-coin"></i>
                        <span>Pagamentos</span>
                    </a>
                </li>
            </ul>
        </div>

        {{--
        <div class="menu-section">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link has-submenu" href="javascript:void(0)"
                        data-bs-toggle="collapse" data-bs-target="#mailboxSubmenu"
                        aria-expanded="false">
                        <i class="bi bi-envelope"></i>
                        <span>Caixa de Correio</span>
                    </a>

                    <ul id="mailboxSubmenu" class="submenu collapse list-unstyled">
                        <li>
                            <a class="nav-link" href="{{ route('mailbox') }}">
                                Caixa de Entrada
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ route('mailbox-compose') }}">
                                Escrever
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ route('mailbox-view') }}">
                                Ver Mensagem
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        --}}
    </nav>
</aside>
