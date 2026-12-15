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
                  <input type="text" class="form-control" id="search" name="search" value="{{ old('search') }}"><br>
                  <!-- mensagem de erro na view pesquisa por inscrições online-->
                  @error('search')
                  <div class="alert alert-danger" role="alert">{{ $message }}</div>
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

{{-- Modal com o resultado da consulta: só aparece se a candidatura existir e não houver erro --}}
@if (isset($enrollment) && ! $errors->has('search'))
<div class="modal fade show d-block" id="enrollmentModal" tabindex="-1" role="dialog" aria-modal="true"
  aria-hidden="false" style="background-color: rgba(0, 0, 0, .5);">

  {{-- Tamanho do modal: largura máxima de 650px (ocupa 95% do ecrã em telemóveis) --}}
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="width: 510px;
  height: 510px;">
    {{-- Cantos arredondados do modal e cabeçalho contido nos cantos --}}
    <div class="modal-content bg-white" style="border-radius: 12px; overflow: hidden;">

      {{-- Cabeçalho: título e X (fecha e volta à página de consulta) --}}
      <div class="modal-header px-4 py-3">
        <h5 class="modal-title">Consulta de candidatura</h5>
        <a href="{{ route('checkout') }}" class="ms-auto ml-auto text-dark text-decoration-none"
          style="font-size: 1.75rem; line-height: 1;" aria-label="Fechar" title="Fechar">
          &times;
        </a>
      </div>

      {{-- Corpo: mais espaço (padding) à volta do conteúdo --}}
      <div class="modal-body px-5 py-4">
        {{-- Dados agrupados em colunas responsivas --}}
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <small class="text-muted d-block">Candidato</small>
            <div>{{ $enrollment->fullName }}</div>
          </div>

          {{-- Data da candidatura --}}
          <div class="col-12 col-md-4">
            <small class="text-muted d-block">Data da candidatura</small>
            <div>{{ $enrollment->created_at->format('d/m/Y') }}</div>
          </div>

          {{-- Estado: verde se aceite, amarelo se ainda estiver pendente --}}
          <div class="col-12 col-md-4">
            <small class="text-muted d-block">Estado</small>
            @if ($enrollment->status === \App\Models\Enrollment::ACCEPTED_STATUS)
            <span class="badge bg-success">Aceite</span>
            @else
            <span class="badge bg-warning text-dark">Pendente</span>
            @endif
          </div>

          {{-- Cursos pretendidos: um quadro por curso (os vazios são ignorados) --}}
          <div class="col-12">
            <p class="mb-2"><strong>Cursos pretendidos:</strong></p>
            @foreach ([$enrollment->course, $enrollment->course2, $enrollment->course3] as $course)
            @if ($course)
            <div class="border rounded p-3 mb-2">{{ $course->courseName }}</div>
            @endif
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endif

<!-- END wrapper -->


<script src="{{ asset('site/js/vendor/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('site/js/custom.js')}}"></script>


@endsection