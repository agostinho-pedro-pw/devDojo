@extends('layouts._site.main') <!-- chama o conteudo da main-->

@section('title', 'Pagina Web - sgSchool')
@section('language', 'pt-PT')

@section('head')

@endsection

@section('content')

    @include('layouts._site.navBar')
    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <div class="hero-container">
                <div class="hero-content">
                    <h1>{{-- Formando Mentes para o Mundo de Amanhã --}}</h1>

                    <p>{{-- Na SGSchool, acreditamos que a educação é a chave para transformar vidas.
                        Oferecemos um ensino de qualidade, promovendo o conhecimento, o desenvolvimento
                        e a preparação dos nossos estudantes para os desafios do futuro. --}}</p>

                    <div class="cta-buttons">
                        <a href="#" class="btn-apply">Inscreva-se Agora</a>
                        <a href="checkEnrollment" class="btn-tour">Consultar Inscrições</a>
                    </div>

                    <div class="announcement">
                        <div class="announcement-badge">Novo</div>
                        <p>Inscrições Abertas – Garanta já a sua vaga na SGSchool!</p>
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
                            <div class="event-date">
                                <span class="month">SET</span>
                                <span class="day">04</span>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <h3>Dia de Portas Abertas</h3>
                            <p>Conheça as nossas instalações, interaja com os nossos professores e descubra os cursos e
                                oportunidades de formação disponíveis na SGSchool.</p>
                        </div>

                        <div class="col-md-2">
                            <a href="#" class="btn-register">Inscreva-se</a>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </main>

    @include('layouts._site.footer')

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('site/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('site/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('site/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('site/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('site/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('site/assets/js/main.js') }}"></script>

@endsection
