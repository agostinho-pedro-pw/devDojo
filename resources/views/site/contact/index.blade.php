@extends('layouts._site.main')
<!--O titulo e a língua-->
@section('title', ' Consultar Inscrição - sgSchool')
@section('language', 'pt-PT')

<!--Herdaddo o header -->
@section('head')

@endsection

<!--Herdando o body da view main.blade.php-->
@section('content')

<div class="probootstrap-search" id="probootstrap-search">
  <a href="#" class="probootstrap-close js-probootstrap-close"><i class="icon-cross"></i></a>
  <form action="#">
    <input type="search" name="s" id="search" placeholder="Search a keyword and hit enter...">
  </form>
</div>

<div class="probootstrap-page-wrapper">
  <!-- Fixed navbar -->
  @include('layouts._site.navBar')

  <section class="probootstrap-section probootstrap-section-colored">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-start section-heading probootstrap-animate">
          <h1 class="mb0">Consulta de Candidaturas</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="probootstrap-section probootstrap-section-sm">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="row probootstrap-gutter0">
            <div class="col-md-4" id="probootstrap-sidebar">
              <div class="probootstrap-sidebar-inner probootstrap-overlap probootstrap-animate">
                <h3>Páginas</h3>
                <ul class="probootstrap-side-menu">

                  <li><a href="{{ route('homePage')}}">Home Page</a></li>
                  <li class="active"><a>Sobre Nós</a></li>
                </ul>
              </div>
            </div>
            <div class="col-md-7 offset-md-1  probootstrap-animate" id="probootstrap-content">
              <h2>Insira o seu Código de inscrição</h2>
              <p>Se por algum acaso esqueceu o codigo de inscrição consulte a direição da instituição</p>
              <form action="#" method="post" class="probootstrap-form">
                <div class="form-group">
                  <label for="name">Codigo da Candidatura</label>
                  <input type="number" class="form-control" id="name" name="name">
                </div>
                <div class="form-group">
                  <input type="submit" class="btn btn-primary btn-lg" id="submit" name="submit"
                    value="Consultar candidatura">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('layouts._site.footer')

</div>
<!-- END wrapper -->


<script src="{{ asset('site/js/vendor/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('site/js/custom.js')}}"></script>


@endsection