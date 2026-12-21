@extends('layouts._site.main') <!-- chama o conteudo da main-->

@section('title', 'Pagina Web - sgSchool')
@section('language', 'pt-PT')

@section('head') <!--  conteudo principal do site-->

@endsection

@section('content')

    <!-- Navigation Bar-->
    @include('layouts._site.navBar')

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <div class="hero-container">
                <div class="hero-content">
                    <h1></h1>
                    <p></p>
                    <div class="cta-buttons">
                        <a href="{{ route('enrollmentsWeb.create') }}" class="btn-apply">Inscreva-se Agora</a>
                        <a href="checkEnrollment" class="btn-tour">Consultar Inscrições</a>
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
                            <h3>98% de Sucesso Académico</h3>
                            <p>Promovemos uma educação de qualidade, incentivando o sucesso e a excelência dos nossos
                                estudantes.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="highlight-item">
                            <div class="icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h3>Ensino Próximo e Personalizado</h3>
                            <p>Valorizamos o acompanhamento individual e a proximidade entre professores e estudantes.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="highlight-item">
                            <div class="icon">
                                <i class="bi bi-globe-americas"></i>
                            </div>
                            <h3>Formação para o Futuro</h3>
                            <p>Preparamos os nossos estudantes com conhecimentos e competências para os desafios do
                                mundo atual.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="event-banner">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            {{-- <div class="event-date">
                                {{-- <span class="month">SET</span>
                                <span class="day">04</span>
                            </div> --}}
                        </div>

                        <div class="col-md-8">
                            {{-- <h3>Dia de Portas Abertas</h3>
                            <p>Conheça as nossas instalações, interaja com os nossos professores e descubra os cursos e
                                oportunidades de formação disponíveis na SGSchool.</p> --}}
                        </div>

                        <div class="col-md-2">
                            {{-- <a href="{{ route('enrollmentsWeb.create') }}" class="btn-register">Inscreva-se</a> --}}
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </main>
    <!-- Rodapé-->
    @include('layouts._site.footer')

@endsection
