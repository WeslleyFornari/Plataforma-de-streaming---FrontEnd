<div class="col-12 col-sm-6 col-lg-4 col-xl-3 my-2">
  <div class="position-relative">
    <div class="card-lg-video">
      <div class="cover">
        <img src="{{ $episode->mediaDesktop->fullpatch()}}" alt="{{ $episode->title }}">
        <!-- <div class="intro">
          <div class="title">{{ $episode->title }}</div>
          <div class="date">
            <span>{{ $episode->created_at->format('d/m/Y') }}</span>
          </div>
        </div> -->
      </div>

      <div class="content">
        <div class="category">{{ $podcast->title }}</div>
        <div class="title">{{ $episode->short_description }}</div>
        <div class="date">
          <span>{{ $episode->created_at->format('d/m/Y') }}</span>
          <span>{{ $episode->duration }}</span>
        </div>

        <a
          href="{{route('episode.index', ['slug'=> $episode->slug])}}"
          class="btnAssistir my-3">
          Assistir
        </a>
        @if(!Auth::check() || (Auth::check() && (!Auth::user()->hasActiveSignature() && !Auth::user()->acessPermit($episode))))
        <div class="planos">
          <div class="icon">
            <i class="icon-currency-dollar"></i>
          </div>
          <div class="valores">
            R$ {{ $episode->price ?? '9,90' }} Individual <br>
            Vire assinante por R$ {{getMoney($activePlan->monthly_price)}}
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>