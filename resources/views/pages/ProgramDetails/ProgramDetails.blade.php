@extends('layouts.app')
@section('page-title',$episode->title)
@section('page-description',$episode->description)
@section('page-img',$episode->mediaMobile->fullpatch())
@section('content')

<section class='theme'>
<img
    src="{{$episode->mediaDesktop->fullpatch()}}"
    alt="Mocked Video Banner"
    class="theme-image desktop" />
    <img
    src="{{$episode->mediaMobile->fullpatch()}}"
    alt="Mocked Video Banner"
    class="theme-image  mobile" />


  <div class='gradient-overlay'></div>

</section>

<div id="get-result">
</div>

<!-- <nav class='row align-items-center justify-content-center text-start m-4'></nav> -->

@endsection

@section('scripts')
<script>
function getSlugFromURL() {
  const path = window.location.pathname;

  const segments = path.split('/');
  return segments[segments.length - 1]; 
}

function loadProgramDetails(slug) {
  $.ajax({
    url: `{{ route('episode.getProgramDetails', ':slug') }}`.replace(':slug', slug),
    method: 'GET',
    success: function (response) {
      $("#get-result").html(response); 
    },
    error: function () {
      $("#get-result").html('<p>Erro ao carregar os detalhes. Tente novamente.</p>');
    },
  });
}

const slug = getSlugFromURL();
if (slug) {
  loadProgramDetails(slug);
}

</script>
@endsection