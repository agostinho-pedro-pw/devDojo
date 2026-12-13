@extends('layouts._site.main')

@section('title', ' Home Page - sgSchool')
@section('language', 'pt-PT')

@section('head')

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
                <h1 class="probootstrap-heading probootstrap-animate">educação é Vida</h1>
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
                <h1 class="probootstrap-heading probootstrap-animate">Helping Each of Our Students Fulfill the
                  Potential</h1>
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

  <section class="probootstrap-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="probootstrap-flex-block">
            <div class="probootstrap-text probootstrap-animate">
              <h3>Sobre a Sgschool</h3>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis explicabo veniam labore ratione illo
                vero voluptate a deserunt incidunt odio aliquam commodi blanditiis voluptas error non rerum temporibus
                optio accusantium!</p>
              <p><a href="#" class="btn btn-primary">Learn More</a></p>
            </div>
            <div class="probootstrap-image probootstrap-animate"
              style="background-image: url('{{ asset('site/img/slider_3.jpg')}}')">
              <a href="https://vimeo.com/45830194" class="btn-video popup-vimeo"><i class="icon-play3"></i></a>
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
              <span class="probootstrap-counter-label">Students Enrolled</span>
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
              <span class="probootstrap-counter-label">Certified Teachers</span>
            </div>
          </div>
        </div>
        <div class="clearfix visible-sm-block d-block d-sm-none-block"></div>
        <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">
          <div class="probootstrap-counter-wrap">
            <div class="probootstrap-icon">
              <i class="icon-library"></i>
            </div>
            <div class="probootstrap-text">
              <span class="probootstrap-counter">
                <span class="js-counter" data-from="0" data-to="99" data-speed="5000"
                  data-refresh-interval="50">1</span>
              </span>
              <span class="probootstrap-counter-label">Passing to Universities</span>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6 col-6 col-xxs-12 probootstrap-animate">

          <div class="probootstrap-counter-wrap">
            <div class="probootstrap-icon">
              <i class="icon-smile2"></i>
            </div>
            <div class="probootstrap-text">
              <span class="probootstrap-counter">
                <span class="js-counter" data-from="0" data-to="100" data-speed="5000"
                  data-refresh-interval="50">1</span>
              </span>
              <span class="probootstrap-counter-label">Parents Satisfaction</span>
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