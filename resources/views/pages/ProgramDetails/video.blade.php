@extends('layouts.app')

@section('content')
<!-- <div class="rotate-message">
    <p>Por favor, vire o dispositivo para o modo paisagem para assistir ao vídeo.</p>
  </div> -->
<div class="video-container">
<video id="player" class="full-screen-player"  id="player" playsinline controls>
  <source src="{{$episode['video']->link}}" type="video/mp4" />
</video>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const player = new Plyr('#player', {
        autoplay: true,
        muted: true,
    });
    const episodeId = "{{ $episode->id }}";

    const getProgressUrl = "{{ route('progress.getProgress', ['episodeId' => ':episodeId']) }}".replace(':episodeId', episodeId);
    const saveProgressUrl = "{{ route('progress.saveProgress') }}";

    let lastSavedTime = 0;

    $.get(getProgressUrl, function (data) {
        if (data && data.progress !== undefined && data.progress > 0) {
            player.currentTime = data.progress;
            lastSavedTime = data.progress;  
        }
    }).fail(function (error) {
        console.error('Error fetching progress:', error);
    });

    setInterval(function () {
        const currentTime = player.currentTime;
        if (Math.floor(currentTime) % 15 === 0 && Math.floor(currentTime) !== lastSavedTime) {
            $.ajax({
                url: saveProgressUrl,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
                data: JSON.stringify({
                    episode_id: episodeId,
                    progress: Math.floor(currentTime),
                }),
                success: function (data) {
                    console.log('Progress saved:', data);
                    lastSavedTime = Math.floor(currentTime);  
                },
                error: function (error) {
                    console.error('Error saving progress:', error);
                },
            });
        }
    }, 1000); 

    try {
        player.fullscreen.enter();
    } catch (error) {
        console.error('Erro ao entrar em tela cheia:', error);
    }

    setTimeout(function () {
        player.muted = false;
        player.volume = 0.5;
    }, 1500);

    const $header = $('header');
    const $footer = $('footer').addClass('d-none');

    let mouseTimeout;

    function hideHeaderFooter() {
        $header.fadeOut(1500);
        $footer.fadeOut(1500);
    }

    function showHeaderFooter() {
        $header.fadeIn(1500);
        $footer.fadeIn(1500);
    }

    $(document).on('mousemove', function () {
        clearTimeout(mouseTimeout);
        showHeaderFooter();
        mouseTimeout = setTimeout(hideHeaderFooter, 1500);
    });

    mouseTimeout = setTimeout(hideHeaderFooter, 1500);
});

</script>
@endsection