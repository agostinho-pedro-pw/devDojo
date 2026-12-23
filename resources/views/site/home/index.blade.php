@extends('layouts._site.main') {{-- Chama o layout principal --}}

@section('title', 'Página Web - sgSchool')
@section('language', 'pt-PT')

@section('head')
@endsection

@section('content')

    {{-- Barra de navegação --}}
    @include('layouts._site.navBar')

    <main class="main">

        {{-- Secção principal --}}
        <section id="hero" class="hero section">

            <div class="hero-container">
                <div class="hero-content">
                    <h1></h1>
                    <p></p>

                    <div class="cta-buttons">
                        <a href="{{ route('enrollmentsWeb.create') }}" class="btn-apply">
                            Inscreva-se Agora
                        </a>
                        <a href="checkEnrollment" class="btn-tour">
                            Consultar Inscrições
                        </a>
                    </div>
                </div>
            </div>

            <div class="highlights-container container">
                <div class="row gy-4">

                    <div class="col-md-4">
                        <div class="highlight-item">
                            <div class="icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <h3>Aprendizagem com bases sólidas</h3>
                            <p>
                                Apoiamos os alunos na compreensão das matérias, na preparação
                                para as provas e na criação de uma rotina de estudo que os ajude
                                a avançar com confiança.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="highlight-item">
                            <div class="icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h3>Acompanhamento de perto</h3>
                            <p>
                                Os professores orientam os alunos, esclarecem as suas dúvidas
                                e acompanham o seu progresso ao longo do ano lectivo.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="highlight-item">
                            <div class="icon">
                                <i class="bi bi-lightbulb-fill"></i>
                            </div>
                            <h3>Preparação para novos desafios</h3>
                            <p>
                                Ajudamos os alunos a desenvolver conhecimentos e capacidades
                                para continuar os estudos, resolver problemas e aproveitar
                                oportunidades na sua comunidade.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="event-banner">
                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-md-2">
                            {{-- Espaço reservado para a data de um evento --}}
                        </div>

                        <div class="col-md-8">
                            {{-- Espaço reservado para informações de um evento --}}
                        </div>

                        <div class="col-md-2">
                            {{-- Espaço reservado para o botão de inscrição --}}
                        </div>

                    </div>
                </div>
            </div>

        </section>

    </main>

    {{-- Rodapé --}}
    @include('layouts._site.footer')

@endsection
