@extends('layouts.my-account')

@section('content')
<div class="container-my-account">
  <div class="container">

    <section class='p-4 d-none d-lg-block'>
      <ul class="nav nav-tabs">
        <li class="row align-items-center justify-content-start nav-item">

          <div class='col-auto'>
            <a
              class='nav-link'
              href="{{route('account.profile')}}">
              Meus Dados
            </a>
          </div>

          <div class='col-auto'>
            <a
              class='nav-link active'
              href="{{route('account.my_purchases')}}">
              Minhas Compras
            </a>
          </div>

          <div class='col-auto'>
            <a
              class='nav-link'
              href="{{route('account.alter_password')}}">
              Alterar Senha
            </a>
          </div>

          <div class='col-auto'>
            <a
              class='nav-link'
              href="{{route('account.history')}}">
              Histórico
            </a>
          </div>
        </li>
      </ul>
    </section>

    <section class='d-flex flex-row align-items-center justify-content-start p-4 d-block d-lg-none'>
    @include('include._menu_account')
      <i class="icon-chevron-right mx-2 account-breadcrumb-icon"></i>
      <a
        class='account-breadcrumb active'
        href="/pages/my_account/profile">
        Minhas Compras
      </a>
    </section>

    <section class='p-4 m-lg-4 mb-4 form-container xl-size'>
      <div class="row align-items-center justify-content-center font-style text-white table-header">
        <p class="col-12 col-lg-3 text-start m-0"></p>
        <p class="col-12 col-lg-3 text-start m-0">Descrição</p>
        <p class="d-none d-lg-block col-4 col-lg-3 text-center m-0">Data</p>
        <p class="d-none d-lg-block col-4 col-lg-3 text-center m-0">Preço</p>
      </div>
    @if($purchases->count() > 0)
    @foreach($purchases as $purchase)
      <div class="row align-items-center justify-content-center purchases-table-body">
        <p class="col-12 col-lg-3 text-center my-2 m-lg-0">
          @if($purchase->plan_id)
          <img src="{{ asset('assets/img/logo.svg') }}" alt="">
          @elseif($purchase->episode && $purchase->episode->mediaDesktop)
          <a href="{{ route('episode.getProgramVideo', ['slug' => $purchase->episode->slug]) }}">
            <img src="{{ $purchase->episode->mediaDesktop->fullpatch() }}" alt="">
          </a>
          @else
          <img src="{{ asset('assets/img/logo.svg') }}" alt="">
          @endif
        </p>
        <p class="col-12 col-lg-3 my-2 m-lg-0">
          {{ $purchase->plan_id ? $purchase->plan->name : ($purchase->episode->title ?? 'Título não disponível') }}
          @if(!$purchase->plan_id && $purchase->episode && $purchase->episode->podcast)
          <br>
          <small>{{ $purchase->episode->podcast->title }}</small>
          @endif
        </p>
        <p class="col-6 col-lg-3 text-center my-2 m-lg-0">{{ $purchase->created_at ? $purchase->created_at->format('d/m/Y') : 'Data indisponível' }}</p>
        <p class="col-6 col-lg-3 text-center my-2 m-lg-0">R$ {{ getMoney($purchase->net_amount ?? 0.00) }}</p>
      </div>
      @endforeach
      @else
      <h4 class="text-white">Você ainda não possui nenhuma compra.</h4>
      @endif
    </section>
  </div>
</div>


@endsection