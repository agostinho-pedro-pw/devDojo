@extends('layouts.main')

@section('title', 'Listar Salas - sgSchool')
@section('language', 'pt-PT')

@section('head')

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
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

    .dashboard-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 3px #0000001a
    }

    /* Hover das linhas da tabela */
    #roomTable.table-hover tbody tr {
        transition: background-color .15s ease
    }

    #roomTable.table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05)
    }

    /* Botões de ação (detalhes, editar, eliminar) */
    #roomTable .btn-action {
        width: 34px;
        height: 34px;
        padding: 0;
        margin: 0 .125rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .15s ease, color .15s ease
    }

    #roomTable .btn-view {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd
    }

    #roomTable .btn-view:hover {
        background-color: #0d6efd;
        color: #fff
    }

    #roomTable .btn-edit {
        background-color: rgba(255, 193, 7, 0.18);
        color: #b58105
    }

    #roomTable .btn-edit:hover {
        background-color: #ffc107;
        color: #212529
    }

    #roomTable .btn-delete {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545
    }

    #roomTable .btn-delete:hover {
        background-color: #dc3545;
        color: #fff
    }

    /* Impressão: esconde tudo o que não é a lista (menu, topo, rodapé, botões, paginação, ações) */
    @media print {

        .sidebar,
        .sidebar-overlay,
        .search-backdrop,
        .top-navbar,
        .dashboard-footer,
        .alert,
        .no-print,
        #noResultsRow,
        #roomTable th:last-child,
        #roomTable td:last-child {
            display: none !important
        }

        body {
            background: #fff
        }

        .main-wrapper {
            margin-left: 0 !important
        }

        .dashboard-content {
            padding: 0
        }

        .dashboard-card {
            border: 0;
            box-shadow: none
        }
    }
</style>
@endsection

@section('content')
<a href="#main-content" class="visually-hidden-focusable">Saltar para o conteúdo principal</a>
<div class="search-backdrop" id="searchBackdrop"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

@include('layouts.sidebar')

<div class="main-wrapper" id="mainWrapper">
    @include('layouts.header')

    <main class="dashboard-content" id="main-content">
        <div class="container-fluid">
            {{--Alerta , com bootstrap--}}
            @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            {{-- Título da página --}}
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Listar Salas</h1>
                <p class="text-muted mb-0">Gerir as salas da instituição.</p>
            </div>

            <div class="dashboard-card">
                {{-- Cabeçalho do cartão: título, total, pesquisa, imprimir e adicionar sala --}}
                <div class="dashboard-card-header py-4 px-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0">Salas registadas</h5>

                            <span class="badge bg-primary-subtle text-primary">{{ $rooms->count() }}</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2 no-print">
                            {{-- Pesquisa: filtra as linhas da tabela (script no fim da página) --}}
                            <input type="search" id="roomSearch" class="form-control" placeholder="Pesquisar salas..."
                                aria-label="Pesquisar salas" style="width: 260px" @disabled($rooms->isEmpty())>

                            {{-- Imprime a lista de salas --}}
                            <button type="button" class="btn btn-outline-primary" onclick="window.print()"
                                @disabled($rooms->isEmpty())>
                                <i class="bi bi-printer me-1" aria-hidden="true"></i>Imprimir
                            </button>

                            {{-- Criar nova sala --}}
                            <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus me-1" aria-hidden="true"></i>Adicionar Sala
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Estado vazio: quando não há salas --}}
                @if ($rooms->isEmpty())
                <div class="py-4 text-center text-muted">Nenhuma sala encontrada.</div>
                @else
                {{-- Tabela de salas --}}
                <table class="table table-custom table-hover align-middle mb-0" id="roomTable">
                    {{-- Títulos das colunas --}}
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Designação</th>
                            <th scope="col">Capacidade</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Uma linha por sala --}}
                        @foreach ($rooms as $room)
                        <tr>
                            <td class="py-2">{{ $room->room_id }}</td>
                            <td class="fw-semibold py-2">{{ $room->designation }}</td>
                            <td class="py-2">{{ $room->capacity }}</td>

                            {{-- Ações: Detalhes, Editar e Eliminar --}}
                            <td class="text-center text-nowrap py-2">
                                {{-- Ver detalhes da sala --}}
                                <a class="btn-action btn-view" href="{{ route('rooms.show', $room) }}" title="Detalhes"
                                    aria-label="Detalhes">
                                    <i aria-hidden="true" class="bi bi-eye"></i>
                                </a>

                                {{-- Editar sala --}}
                                <a class="btn-action btn-edit" href="{{ route('rooms.edit', $room) }}" title="Editar"
                                    aria-label="Editar">
                                    <i aria-hidden="true" class="bi bi-pencil"></i>
                                </a>

                                {{-- Eliminar sala (DELETE com confirmação) --}}
                                <form class="d-inline" action="{{ route('rooms.destroy', $room) }}" method="POST"
                                    onsubmit="return confirm('Eliminar esta sala?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Eliminar"
                                        aria-label="Eliminar">
                                        <i aria-hidden="true" class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                        {{-- Mensagem mostrada quando a pesquisa não encontra nenhuma sala --}}
                        <tr id="noResultsRow" hidden>
                            <td colspan="4" class="text-center text-muted py-4">Nenhum registo encontrado</td>
                        </tr>
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </main>

    @include('layouts.footer')
</div>

{{-- Pesquisa: mostra só as linhas que contêm o texto escrito --}}
<script>
    const roomSearch = document.getElementById('roomSearch');

    roomSearch.addEventListener('input', function () {
        const text = this.value.toLowerCase();
        let visibleRows = 0;

        document.querySelectorAll('#roomTable tbody tr:not(#noResultsRow)').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(text);

            if (!row.hidden) {
                visibleRows++;
            }
        });

        // Mostra a mensagem apenas quando nenhuma linha corresponde à pesquisa
        document.getElementById('noResultsRow').hidden = visibleRows > 0;
    });
</script>
@endsection