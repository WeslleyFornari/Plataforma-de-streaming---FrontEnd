@extends('layouts.app2')

@section('banner')
<section id="banner">
  @foreach ($banners as $banner)
  <div class="item">
    <div class="content">
      <p>{{ $banner->title }}</p>
      <div class="action">
        @if ($banner->link_url)
        <a href="{{ $banner->link_url }}" class="btn btn-brand btn-lg">{{ $banner->cta_text }}</a>
        @endif
      </div>
    </div>
    <a href="{{ $banner->link_url }}" >
    <img src="{{ $banner->mediaDesktop->fullpatch()}}" alt="{{ $banner->title }}">
    </a>
  </div>
  @endforeach
</section>
@endsection

@section('content')
@foreach ($podcasts as $podcast)
<section id="carrossel-contents">
  <h2>
    {{ $podcast->title }}
  </h2>

  <div class="lista-carrossel">
    @foreach($podcast->episodes as $episode)
    @include('include._card', ['episode' => $episode])
    @endforeach
  </div>
</section>
@endforeach

@endsection


@section('scripts')
<script>

</script>
@endsection