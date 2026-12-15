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
            <div class="col-md-7 offset-md-1  probootstrap-animate" id="probootstrap-content">
              <h2>Insira o seu Código de inscrição ou BI</h2>
              <p>Se por algum acaso esqueceu o codigo de inscrição consulte a direição da instituição</p>
              <form action="{{ route('checkEnrollments.search') }}" method="get" class="probootstrap-form">
                <div class="form-group">
                  <label for="search">Código da Candidatura ou BI</label>
                  <input type="text" class="form-control" id="search" name="search" value="{{ old('search') }}">
                  @error('search')
                    <span class="text-danger">{{ $message }}</span>
                  @enderror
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

{{-- Modal com o resultado da consulta da candidatura. --}}
@if (isset($enrollment))
<div class="modal fade show d-block" id="enrollmentModal" tabindex="-1" role="dialog" aria-modal="true"
    aria-hidden="false" style="background-color: rgba(0, 0, 0, .5);">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content bg-white">
            <div class="modal-header">
                <h5 class="modal-title">Consulta de candidatura</h5>
                <a href="{{ route('checkout') }}"
                    class="ms-auto ml-auto text-dark text-decoration-none border-0 bg-transparent"
                    style="font-size: 1.75rem; line-height: 1;" aria-label="Fechar" title="Fechar">
                    &times;
                </a>
            </div>
            <div class="modal-body">
                <p><strong>Candidato:</strong> {{ $enrollment->fullName }}</p>
                <p><strong>Cursos pretendidos:</strong></p>
                @foreach ([$enrollment->course, $enrollment->course2, $enrollment->course3] as $course)
                    @if ($course)
                    <p>{{ $course->courseName }}</p>
                    @endif
                @endforeach
                <p>
                    <strong>Estado:</strong>
                    @if ($enrollment->status === \App\Models\Enrollment::ACCEPTED_STATUS)
                    <span class="badge bg-success">Aceite</span>
                    @else
                    <span class="badge bg-warning text-dark">Pendente</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- END wrapper -->


<script src="{{ asset('site/js/vendor/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('site/js/custom.js')}}"></script>


@endsection