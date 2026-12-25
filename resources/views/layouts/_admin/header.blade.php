<header class="navbar top-navbar">
    <div class="container-fluid d-flex align-items-center h-100">
        <button type="button" class="hamburger-menu" id="sidebarToggle" aria-label="Abrir ou fechar a barra lateral"
            aria-controls="sidebar">
            <i class="bi bi-list"></i>
        </button>

        <nav aria-label="Navegação estrutural" class="d-none d-lg-block ms-3">
        </nav>

        <div class="navbar-brand d-lg-none fw-bold me-auto"></div>

        @php
            $userName = auth()->user()->name;
            $nameParts = collect(explode(' ', trim($userName)))->filter()->values();
            $initials = mb_strtoupper(mb_substr($nameParts->first(), 0, 1));

            if ($nameParts->count() > 1) {
                $initials .= mb_strtoupper(mb_substr($nameParts->last(), 0, 1));
            }
        @endphp

        <div class="dropdown ms-auto">
            <button type="button" class="btn btn-light d-flex align-items-center" data-bs-toggle="dropdown"
                aria-expanded="false" aria-label="Menu do utilizador {{ $userName }}">
                <span class="user-avatar me-2">{{ $initials }}</span>
                <span class="d-none d-md-inline">{{ $userName }}</span>
                <i class="bi bi-chevron-down ms-2" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                @if (auth()->user()->role !== 'aluno')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile') }}">
                        <i class="bi bi-person me-2" aria-hidden="true"></i>Perfil
                    </a>
                </li>
                @endif
                <li>
                    <a class="dropdown-item" href="{{ route('admin.settings') }}">
                        <i class="bi bi-gear me-2" aria-hidden="true"></i>Definições
                    </a>
                </li>
                @if (auth()->user()->role !== 'aluno')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.help') }}">
                        <i class="bi bi-question-circle me-2" aria-hidden="true"></i>Ajuda
                    </a>
                </li>
                @endif
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item" type="submit">
                            <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Sair
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
