@extends('layouts._admin.account')

@section('title', 'Perfil - sgSchool')

@section('account-content')
    <section class="dashboard-card p-4" aria-labelledby="profile-title">
        <h1 class="h4 mb-4" id="profile-title">Perfil</h1>

        <dl class="row mb-0">
            <dt class="col-sm-3">Nome</dt>
            <dd class="col-sm-9">{{ auth()->user()->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ auth()->user()->username }}</dd>
        </dl>
    </section>
@endsection
