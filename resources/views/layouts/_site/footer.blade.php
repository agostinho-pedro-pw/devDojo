<footer id="footer" class="footer-16 footer position-relative dark-background">
    <div class="container">
        <div class="footer-main">
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="brand-section">
                        <a href="{{ route('homePage') }}" class="logo d-flex align-items-center mb-3">
                            <i class="bi bi-mortarboard-fill" aria-hidden="true"></i>
                            <span class="sitename">SGSchool</span>
                        </a>
                        <p class="brand-description">
                            Uma escola dedicada à aprendizagem e ao futuro dos seus alunos.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="nav-column">
                        <h6>Links rápidos</h6>
                        <nav class="footer-nav" aria-label="Links rápidos">
                            <a href="{{ route('homePage') }}"><i class="bi bi-house-door" aria-hidden="true"></i> Início</a>
                            <a href="{{ route('enrollmentsWeb.create') }}"><i class="bi bi-pencil-square" aria-hidden="true"></i> Inscrição</a>
                            <a href="{{ route('checkEnrollment') }}"><i class="bi bi-search" aria-hidden="true"></i> Consultar inscrição</a>
                            <a href="{{ route('login') }}"><i class="bi bi-lock-fill" aria-hidden="true"></i> Área restrita</a>
                        </nav>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="nav-column">
                        <h6>Atendimento</h6>
                        <p class="footer-detail">
                            <i class="bi bi-clock" aria-hidden="true"></i>
                            {{-- Exemplo: ajuste este horário ao atendimento real. --}}
                            <span>Segunda a sexta, das 08h00 às 15h30</span>
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="nav-column">
                        <h6>Contactos</h6>
                        <div class="footer-contact-list">
                            <p class="footer-detail">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                <a href="https://www.google.com/maps/search/?api=1&amp;query=Bairro%20dos%20CTTs%2C%20Km7%20Luanda%20Angola" target="_blank" rel="noopener noreferrer">
                                    Bairro dos CTTs, Km7 – Luanda/Angola
                                </a>
                            </p>
                            <p class="footer-detail">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <a href="tel:+244957753234">+244 957 753 234</a>
                            </p>
                            <p class="footer-detail">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                                <a href="mailto:sgschool@gmail.com">sgschool@gmail.com</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright text-center">
                <p>© {{ now()->year }} SGSchool. Todos os direitos reservados.</p>
            </div>
        </div>
    </div>
</footer>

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
