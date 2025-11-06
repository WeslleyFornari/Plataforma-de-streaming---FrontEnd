@extends('layouts.app')

@section('styles')

@endsection

@section('content')

<section class='theme'>
  <img
    class="theme-image" 
    alt="Mocked Video Banner"
    src="{{asset('assets/img/mocked_video_banner.jpg')}}"
  />
  <div class='gradient-overlay'></div>
</section>

@include('Components.ProgramDetails.BoughtProgram.BoughtProgram')

<!-- <nav class='row align-items-center justify-content-center text-start m-4'></nav> -->

@endsection

@section('scripts')
<script>

</script>
@endsection