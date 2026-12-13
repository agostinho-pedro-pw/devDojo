@extends('layouts._site.main')

@section('title', ' Home Page - sgSchool')
@section('language', 'pt-PT')

@section('head')

<style>
  * {
    box-sizing: border-box;
  }

  @media (min-width: 1200px) {
    .container {
      width: 96% !important;
      max-width: 1800px !important;
    }
  }

  @media (min-width: 1600px) {
    .container {
      width: 94% !important;
      max-width: 2000px !important;
    }
  }

  @media (min-width: 2000px) {
    .container {
      width: 92% !important;
      max-width: 2200px !important;
    }
  }

  /* Secção Sobre */
  .about-section .container {
    width: 90%;
    max-width: 1250px;
  }

  .about-section .probootstrap-flex-block {
    width: 100%;
  }

  .about-section .probootstrap-text {
    width: 100%;
    max-width: 100%;
    padding: 45px 55px;
  }

  /* Logótipo SGSchool */
  .probootstrap-navbar .sgschool-logo {
    display: inline-flex !important;
    align-items: center;
    gap: 10px;
    padding: 25px 15px;
    margin: 0;
    color: #222 !important;
    font-size: 25px !important;
    font-weight: 800 !important;
    letter-spacing: 1px;
    text-decoration: none !important;
    line-height: 1;
    white-space: nowrap;
    visibility: visible !important;
    opacity: 1 !important;
  }

  .probootstrap-navbar .sgschool-logo i {
    font-size: 32px;
    color: #5855E4 !important;
  }

  .probootstrap-navbar .sgschool-logo .school-text {
    color: #5855E4 !important;
  }

  .probootstrap-navbar .sgschool-logo:hover {
    text-decoration: none !important;
  }

  /* Responsividade */
  @media (max-width: 768px) {
    .probootstrap-navbar .sgschool-logo {
      font-size: 21px !important;
      padding: 15px 10px;
    }

    .probootstrap-navbar .sgschool-logo i {
      font-size: 27px;
    }
  }

  @media (max-width: 767px) {
    .about-section .container {
      width: 100%;
    }

    .about-section .probootstrap-text {
      padding: 30px 20px;
    }
  }
</style>

@endsection

@section('content')

<div class="probootstrap-search" id="probootstrap-search">
  <a href="#" class="probootstrap-close js-probootstrap-close"><i class="icon-cross"></i></a>
  <form action="#">
    <input type="search" name="s" id="search" placeholder="Search a keyword and hit enter...">
  </form>
</div>

<div class="probootstrap-page-wrapper">
  <!-- Fixed navbar -->
  {{-- NavBar do homePage --}}
  @include('layouts._site.navBar')

  <section class="flexslider">
    <ul class="slides">
      <li style="background-image: url('{{ asset('site/img/slider_1.jpg')}}')" class="overlay">
        <div class="container">
          <div class="row">
            <div class="col-md-8 offset-md-2">
              <div class="probootstrap-slider-text text-center">
                <h1 class="probootstrap-heading probootstrap-animate">O seu futuro Brilhante é o nosso objectivo</h1>
              </div>
            </div>
          </div>
        </div>
      </li>
      <li style="background-image: url('{{ asset('site/img/slider_2.jpg') }}')" class="overlay">
        <div class="container">
          <div class="row">
            <div class="col-md-8 offset-md-2">
              <div class="probootstrap-slider-text text-center">
                <h1 class="probootstrap-heading probootstrap-animate">O FUTURO COMEÇA COM A EDUCAÇÃO.</h1>
              </div>
            </div>
          </div>
        </div>

      </li>
      <li style="background-image: url('{{ asset('site/img/slider_3.jpg')}}')" class="overlay">
        <div class="container">
          <div class="row">
            <div class="col-md-8 offset-md-2">
              <div class="probootstrap-slider-text text-center">
                <h1 class="probootstrap-heading probootstrap-animate">Ajudando cada um dos Nossos Estudantes a Alcançar
                  Todo o Seu Potencial.</h1>
              </div>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </section>

  <section class="probootstrap-section probootstrap-section-colored">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-start section-heading probootstrap-animate">
          <h2>Seja bem-vindo a escola de Excelência</h2>
        </div>
      </div>
    </div>
  </section>

  <section class="probootstrap-section about-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="probootstrap-flex-block">
            <div class="probootstrap-text probootstrap-animate">
              <h3>Sobre a SGSchool</h3>
              <p>
                A SGSchool é uma instituição dedicada à formação de qualidade, promovendo conhecimento, desenvolvimento
                de competências e oportunidades para um futuro melhor. Através de um ensino comprometido com a
                excelência, preparamos estudantes para os desafios do mercado de trabalho e da sociedade.
              </p>
              <p><a href="#" class="btn btn-primary">Saiba Mais</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="probootstrap-section" id="probootstrap-counter">
    <div class="container">

      <div class="row">
        <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">
          <div class="probootstrap-counter-wrap">
            <div class="probootstrap-icon">
              <i class="icon-users2"></i>
            </div>
            <div class="probootstrap-text">
              <span class="probootstrap-counter">
                <span class="js-counter" data-from="0" data-to="20203" data-speed="5000"
                  data-refresh-interval="50">1</span>
              </span>
              <span class="probootstrap-counter-label">Estudantes Matriculados</span>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">
          <div class="probootstrap-counter-wrap">
            <div class="probootstrap-icon">
              <i class="icon-user-tie"></i>
            </div>
            <div class="probootstrap-text">
              <span class="probootstrap-counter">
                <span class="js-counter" data-from="0" data-to="139" data-speed="5000"
                  data-refresh-interval="50">1</span>
              </span>
              <span class="probootstrap-counter-label">Professores Certificados</span>
            </div>
          </div>
        </div>
        <div class="clearfix visible-sm-block d-block d-sm-none-block"></div>
        <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">
          <div class="probootstrap-counter-wrap">
            <div class="probootstrap-icon">
              <i class="icon-book"></i>
            </div>
            <div class="probootstrap-text">
              <span class="probootstrap-counter">
                <span class="js-counter" data-from="0" data-to="99" data-speed="5000"
                  data-refresh-interval="50">1</span>
              </span>
              <span class="probootstrap-counter-label">Total de Cursos</span>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">

          <div class="probootstrap-counter-wrap">
            <div class="probootstrap-icon">
              <i class="icon-user-plus"></i>
            </div>
            <div class="probootstrap-text">
              <span class="probootstrap-counter">
                <span class="js-counter" data-from="0" data-to="100" data-speed="5000"
                  data-refresh-interval="50">1</span>
              </span>
              <span class="probootstrap-counter-label">Total de Candidatos</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {{-- Footer da homePage --}}
  @include('layouts._site.footer')

</div>
<!-- END wrapper -->

<script src="{{ asset('site/js/vendor/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('site/js/custom.js')}}"></script>

@endsection