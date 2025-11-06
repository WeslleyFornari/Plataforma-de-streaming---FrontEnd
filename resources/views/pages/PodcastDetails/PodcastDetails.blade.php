@extends('layouts.app')
@section('page-title',$podcast->title)
@section('page-description',$podcast->description)
@section('page-img',$podcast->mediaMobile->fullpatch())

@section('content')

<section class='theme'>
  <img
    src="{{$podcast->mediaDesktop->fullpatch()}}"
    alt="Mocked Video Banner"
    class="theme-image desktop" />
    <img
    src="{{$podcast->mediaMobile->fullpatch()}}"
    alt="Mocked Video Banner"
    class="theme-image mobile" />
  <div class='gradient-overlay'></div>

</section>

<section class='container d-flex align-items-center justify-content-start'>
  <div class='details-content'>

    <div class='px-4 py-2'>
      <div class='program-details-style'>
        <div class='row align-items-center justify-content-center'>

          <div class='col-12 text-right mb-2'>
            <p class='m-0 program-title'>{{$podcast->title ?? ''}}</p>
          </div>

          <div class='col-12 text-right my-2'>
            <p class='m-0 program-description'>
              {{$podcast->description ?? ''}}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Lista de Episódios -->
@if($podcast->episodes->count() > 0)
<section class="container position-relative all-cards-container">

  <h2 class="all-cards-title">
    Episódios ({{$podcast->episodes->count()}})
  </h2>

    <div class='row align-items-center justify-content-start'>
    @foreach($podcast->episodes as $episode)
        @include('include._card-lg', ['episode' => $episode])
        @endforeach
    </div>
</section>
@endif


@endsection

@section('scripts')

@endsection