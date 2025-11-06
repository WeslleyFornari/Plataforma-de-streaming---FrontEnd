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
              class='nav-link'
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
              class='nav-link active'
              href="{{route('account.history')}}">
              Histórico
            </a>
          </div>
        </li>
      </ul>
    </section>

    <section class='d-flex flex-row align-items-center justify-content-start p-4 d-block d-lg-none'>
      <a
        class='account-breadcrumb inactive'
        href="{{route('account.profile')}}">
        Minha conta
      </a>
      <i class="icon-chevron-right mx-2 account-breadcrumb-icon"></i>
      <a
        class='account-breadcrumb active'
        href="/pages/my_account/profile">
        Histórico
      </a>
    </section>

    <section class='p-4 m-lg-4 mb-4 form-container xl-size'>
      @if($videosWatched->count() > 0)
      @foreach($videosWatched as $video)
      <div class="row align-items-center justify-content-center p-2 history-table-body">
        <div class='col-4 col-lg-3 p-0'>
          @if($video->episode && $video->episode->mediaDesktop)
          <a href="{{ route('episode.getProgramVideo', ['slug' => $video->episode->slug]) }}">
            <img class="table-image" src="{{ $video->episode->mediaDesktop->fullpatch() }}" style="width: 30%;" />
          </a>
          @else
          <img class="table-image" src="{{ asset('assets/img/logo.svg') }}" alt="Imagem não disponível" style="width: 30%;" />
          @endif
        </div>

        <div class='col-8 col-lg-9'>
          <div class='custom-display'>
            <p class="col-12 col-lg-8 text-start my-2 m-lg-0">
              {{ $video->episode->title ?? 'Título do episódio não disponível' }} - {{ gmdate('i:s', $video->progress ?? 0) }} <small>({{$video->getCompletionPercentage()}}%)</small>
              <br>
              <small>{{$video->episode->podcast->title ?? ''}}</small>
            </p>
            <p class="col-12 col-lg-2 text-start my-2 m-lg-0">
              {{ $video->updated_at ? $video->updated_at->format('d/m/Y') : ($video->created_at ? $video->created_at->format('d/m/Y') : 'Data não disponível') }}
            </p>
            <p class="col-12 col-lg-2 text-start my-2 m-lg-0">
              <a 
                href="#" 
                class="text-decoration-none text-white reset-progress"
                data-episode-id="{{ $video->episode->id }}"
                data-completion="{{ $video->getCompletionPercentage() }}"
                data-redirect-url="{{ $video->getCompletionPercentage() != 100 ? route('episode.getProgramVideo', ['slug' => $video->episode->slug]) : route('progress.resetProgress', ['episodeId' => $video->episode->id]) }}"
              >
                {{ $video->getCompletionPercentage() === 100 ? 'Assistir novamente' : 'Continuar assistindo' }}
              </a>
            </p>
          </div>
        </div>
      </div>
      @endforeach
      @else
      <h4 class="text-white">Você ainda não assistiu nenhum vídeo.</h4>
      @endif
    </section>
  </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
  $('.reset-progress').on('click', function(e) {
    e.preventDefault();
    
    const episodeId = $(this).data('episode-id');
    const redirectUrl = $(this).data('redirect-url');
    const percentage = $(this).data('completion')

    if(percentage != 100){
      window.location.href = redirectUrl;
    }

    $.ajax({
      url: redirectUrl,
      type: 'POST',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        if (response.message === 'Progress reset successfully') {
          window.location.href = redirectUrl;
        }
      },
      error: function(xhr) {
        console.error('Erro ao resetar progresso:', xhr.responseText);
      }
    });
  });
});
</script>
@endsection