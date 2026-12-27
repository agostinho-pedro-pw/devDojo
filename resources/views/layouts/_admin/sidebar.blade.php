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

        @if (auth()->user()->role === 'admin')
        {{-- Secção principal. --}}
        <div class="menu-section">
            <div class="menu-section-title">Principal</div>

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
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                        href="{{ route('users.index') }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Utilizadores</span>
                    </a>
                </li>
            </ul>
        </div>
        @endif

        @if (in_array(auth()->user()->role, ['admin', 'secretaria'], true))
        {{-- Secção da secretaria. --}}
        <div class="menu-section">
            <div class="menu-section-title">Secretaria</div>
            <ul class="nav flex-column">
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
        @endif

        @if (in_array(auth()->user()->role, ['admin', 'secretaria'], true))
        {{-- Secção financeira. --}}
        <div class="menu-section">
            <div class="menu-section-title">Secção Financeira</div>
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
        @endif

        @if (auth()->user()->role === 'professor')
        <div class="menu-section">
            <div class="menu-section-title">Área do Professor</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('studentsByClass.*') ? 'active' : '' }}"
                        href="{{ route('studentsByClass.index') }}">
                        <i class="bi bi-people"></i>
                        <span>As minhas turmas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('scores.*') ? 'active' : '' }}"
                        href="{{ route('scores.index') }}">
                        <i class="bi bi-journal-check"></i>
                        <span>Notas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}"
                        href="{{ route('attendances.index') }}">
                        <i class="bi bi-calendar2-check"></i>
                        <span>Faltas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pauta.*') ? 'active' : '' }}"
                        href="{{ route('pauta.index') }}">
                        <i class="bi bi-table"></i>
                        <span>Pauta</span>
                    </a>
                </li>
            </ul>
        </div>
        @endif

        @if (auth()->user()->role === 'aluno')
        <div class="menu-section">
            <div class="menu-section-title">Área do Aluno</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.portal.index') ? 'active' : '' }}"
                        href="{{ route('student.portal.index') }}">
                        <i class="bi bi-house-door"></i>
                        <span>Início</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.portal.data') ? 'active' : '' }}"
                        href="{{ route('student.portal.data') }}">
                        <i class="bi bi-person-vcard"></i>
                        <span>Meus dados</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.portal.scores') ? 'active' : '' }}"
                        href="{{ route('student.portal.scores') }}">
                        <i class="bi bi-journal-text"></i>
                        <span>Minhas notas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.portal.pauta') ? 'active' : '' }}"
                        href="{{ route('student.portal.pauta') }}">
                        <i class="bi bi-table"></i>
                        <span>Pauta</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.portal.report_cards') ? 'active' : '' }}"
                        href="{{ route('student.portal.report_cards') }}">
                        <i class="bi bi-file-earmark-medical"></i>
                        <span>Boletim</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.portal.absences') ? 'active' : '' }}"
                        href="{{ route('student.portal.absences') }}">
                        <i class="bi bi-calendar2-x"></i>
                        <span>Faltas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}"
                        href="{{ route('admin.settings') }}">
                        <i class="bi bi-key"></i>
                        <span>Alterar palavra-passe</span>
                    </a>
                </li>
            </ul>
        </div>
        @endif

        @if (auth()->user()->role === 'admin')
        {{-- Secção da gestão académica. --}}
        <div class="menu-section">
            <div class="menu-section-title">Gestão Académica</div>
            <ul class="nav flex-column">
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
                    <a class="nav-link has-submenu {{ request()->routeIs('classes.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#classesSubmenu"
                        aria-expanded="{{ request()->routeIs('classes.*') ? 'true' : 'false' }}">
                        <i class="bi bi-bar-chart-steps"></i>
                        <span>Classes</span>
                    </a>

                    <ul id="classesSubmenu"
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
                    <a class="nav-link has-submenu {{ request()->routeIs('curriculums.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#curriculumsSubmenu"
                        aria-expanded="{{ request()->routeIs('curriculums.*') ? 'true' : 'false' }}">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Plano Curricular</span>
                    </a>

                    <ul id="curriculumsSubmenu"
                        class="submenu collapse {{ request()->routeIs('curriculums.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('curriculums.create') ? 'active' : '' }}"
                                href="{{ route('curriculums.create') }}">Adicionar Plano</a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('curriculums.index', 'curriculums.show', 'curriculums.edit') ? 'active' : '' }}"
                                href="{{ route('curriculums.index') }}">Listar Plano Curricular</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        @endif

        @if (in_array(auth()->user()->role, ['admin', 'secretaria'], true))
        {{-- Secção da gestão escolar. --}}
        <div class="menu-section">
            <div class="menu-section-title">Gestão Escolar</div>
            <ul class="nav flex-column">
                @if (auth()->user()->role === 'admin')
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
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('studentsByClass.*') ? 'active' : '' }}"
                        href="{{ route('studentsByClass.index') }}">
                        <i class="bi bi-people"></i>
                        <span>Alunos por turma</span>
                    </a>
                </li>

                @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}"
                        href="{{ route('attendances.index') }}">
                        <i class="bi bi-calendar2-check"></i>
                        <span>Faltas</span>
                    </a>
                </li>
                @endif

                @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('yearResults.*') ? 'active' : '' }}"
                        href="{{ route('yearResults.index') }}">
                        <i class="bi bi-award"></i>
                        <span>Fim do ano lectivo</span>
                    </a>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pauta.*') ? 'active' : '' }}"
                        href="{{ route('pauta.index') }}">
                        <i class="bi bi-table"></i>
                        <span>Pauta virtual</span>
                    </a>
                </li>

                @if (auth()->user()->role === 'admin')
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
                @endif
            </ul>
        </div>
        @endif

        @if (auth()->user()->role === 'admin')
        {{-- Secção do corpo docente. --}}
        <div class="menu-section">
            <div class="menu-section-title">Corpo Docente</div>
            <ul class="nav flex-column">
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
                    <a class="nav-link has-submenu {{ request()->routeIs('teachingAssignments.*') ? 'active' : '' }}"
                        href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#teachingAssignmentsSubmenu"
                        aria-expanded="{{ request()->routeIs('teachingAssignments.*') ? 'true' : 'false' }}">
                        <i class="bi bi-person-workspace"></i>
                        <span>Atribuições</span>
                    </a>

                    <ul id="teachingAssignmentsSubmenu"
                        class="submenu collapse {{ request()->routeIs('teachingAssignments.*') ? 'show' : '' }} list-unstyled">
                        <li>
                            <a class="nav-link {{ request()->routeIs('teachingAssignments.create') ? 'active' : '' }}"
                                href="{{ route('teachingAssignments.create') }}">Adicionar Atribuição</a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('teachingAssignments.index', 'teachingAssignments.show', 'teachingAssignments.edit') ? 'active' : '' }}"
                                href="{{ route('teachingAssignments.index') }}">Listar Atribuições</a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('scores.*') ? 'active' : '' }}"
                        href="{{ route('scores.index') }}">
                        <i class="bi bi-journal-check"></i>
                        <span>Notas</span>
                    </a>
                </li>
            </ul>
        </div>
        @endif

    </nav>
</aside>
