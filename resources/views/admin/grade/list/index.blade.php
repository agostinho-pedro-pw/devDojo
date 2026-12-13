@extends('layouts._admin.main')

@section('title', 'Listar Classes - sgSchool')
@section('language', 'pt-PT')

@section('head')

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<script type="module" crossorigin src="{{ asset('dashboard/assets/dist/assets/main-ZZRh_wak.js') }}"></script>
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-BV-wpnXD.css') }}">
<link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">

<link rel="stylesheet" href="{{ asset('dashboard/assets/css/grade.css')}}">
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
            {{--Alerta , com bootstrap--}}
            @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            {{-- Título da página --}}
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Listar Classes</h1>
                <p class="text-muted mb-0">Gerir as classes.</p>
            </div>

            <div class="dashboard-card">
                {{-- Cabeçalho do cartão: título, total, pesquisa, imprimir e adicionar classe --}}
                <div class="dashboard-card-header py-4 px-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0">Classes registadas</h5>

                            <span class="badge bg-primary-subtle text-primary">{{ $classLevels->count() }}</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2 no-print">
                            {{-- Pesquisa: filtra as linhas da tabela (script no fim da página) --}}
                            <input type="search" id="classSearch" class="form-control"
                                placeholder="Pesquisar classes..." aria-label="Pesquisar classes" style="width: 260px"
                                @disabled($classLevels->isEmpty())>

                            {{-- Imprime a lista de classes --}}
                            <button type="button" class="btn btn-outline-primary" onclick="window.print()"
                                @disabled($classLevels->isEmpty())>
                                <i class="bi bi-printer me-1" aria-hidden="true"></i>Imprimir
                            </button>

                            {{-- Criar nova classe --}}
                            <a href="{{ route('classes.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus me-1" aria-hidden="true"></i>Adicionar Classe
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Estado vazio: quando não há classes --}}
                @if ($classLevels->isEmpty())
                <div class="py-4 text-center text-muted">Nenhuma classe encontrada.</div>
                @else
                {{-- Tabela de classes --}}
                <table class="table table-custom table-hover align-middle mb-0" id="classTable">
                    {{-- Títulos das colunas --}}
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome da Classe</th>
                            <th scope="col">Descrição</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Uma linha por classe --}}
                        @foreach ($classLevels as $classLevel)
                        <tr>
                            <td class="py-2">{{ $classLevel->classLevelId }}</td>
                            <td class="fw-semibold py-2">{{ $classLevel->classLevelName }}</td>
                            <td class="text-muted py-2">{{ $classLevel->description }}</td>

                            {{-- Ações: Detalhes, Editar e Eliminar --}}
                            <td class="text-center text-nowrap py-2">
                                {{-- Ver detalhes da classe --}}
                                <a class="btn-action btn-view" href="{{ route('classes.show', $classLevel) }}"
                                    title="Detalhes" aria-label="Detalhes">
                                    <i aria-hidden="true" class="bi bi-eye"></i>
                                </a>

                                {{-- Editar classe --}}
                                <a class="btn-action btn-edit" href="{{ route('classes.edit', $classLevel) }}"
                                    title="Editar" aria-label="Editar">
                                    <i aria-hidden="true" class="bi bi-pencil"></i>
                                </a>

                                {{-- Eliminar classe (DELETE com confirmação) --}}
                                <form class="d-inline" action="{{ route('classes.destroy', $classLevel) }}"
                                    method="POST" onsubmit="return confirm('Eliminar esta classe?');">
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

                        {{-- Mensagem mostrada quando a pesquisa não encontra nenhuma classe --}}
                        <tr id="noResultsRow" hidden>
                            <td colspan="4" class="text-center text-muted py-4">Nenhum registo encontrado</td>
                        </tr>
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </main>

    @include('layouts._admin.footer')
</div>

{{-- Pesquisa: mostra só as linhas que contêm o texto escrito --}}
<script>
    const classSearch = document.getElementById('classSearch');

    classSearch.addEventListener('input', function () {
        const text = this.value.toLowerCase();
        let visibleRows = 0;

        document.querySelectorAll('#classTable tbody tr:not(#noResultsRow)').forEach(function (row) {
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