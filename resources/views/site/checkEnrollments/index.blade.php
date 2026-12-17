@extends('layouts._site.main') <!-- chama o conteudo da main-->

@section('title', 'Pagina Web - sgSchool')
@section('language', 'pt-PT')

@section('head')

@endsection

@section('content')


    <body class="contact-page">

        @include('layouts._site.navBar')
        <main class="main">

            <!-- Page Title -->
            <div class="page-title">
                <div class="heading">
                    <div class="container">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title">Consulta de Inscrições</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- End Page Title -->
            <section id="contact" class="contact section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="form-wrapper">
                                <form action="forms/contact.php" method="post" role="form" class="php-email-form">

                                    <div class="row align-items-center g-2">
                                        <div class="col-md-9 form-group">
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-search"></i>
                                                </span>

                                                <input type="text" name="name" class="form-control"
                                                    placeholder="Insira o código da candidatura ou número do BI" required>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <button type="submit" class="btn w-100">
                                                <i class="bi bi-arrow-right-circle me-2"></i>
                                                Consultar
                                            </button>
                                        </div>
                                    </div>

                                    <div class="my-3">
                                        <div class="loading">A consultar...</div>
                                        <div class="error-message"></div>
                                        <div class="sent-message">
                                            Consulta realizada com sucesso!
                                        </div>
                                    </div>

                                </form>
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
