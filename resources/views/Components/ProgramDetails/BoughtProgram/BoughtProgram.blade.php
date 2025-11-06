<section class='container d-flex align-items-center justify-content-start'>
  <div class='details-content'>

    <div class='px-4 py-2'>
      <div class='program-details-style'>
        <div class='row align-items-center justify-content-center'>

          <div class='col-12 text-right mb-2'>
            <p class='m-0 program-title'>{{$episode->title ?? ''}}</p>
          </div>

          <div class='col-12 text-right my-2'>
            <p class='m-0 program-description'>
              {{$episode->description ?? ''}}
          </div>
        </div>
      </div>
    </div>

    <div class='px-4 py-2'>
      <div class='p-4 program-details-btn-style'>
        <div class='row align-items-center justify-content-between'>

          <div class='col-6 text-center border-right'>
            <a
              href="{{ route('episode.getProgramVideo', ['slug' => $episode->slug]) }}"
              class='yellow-btn d-flex align-items-center justify-content-center'>
              Assistir
            </a>
          </div>

          <div class='col-6 d-flex align-items-center justify-content-center'>
            <!-- <button
              class='d-flex align-items-center justify-content-center grey-btn share-btn'>
              <i class='icon-share-07 custom-share'></i>
            </button> -->
            <div class="menu position-absolute">
              <div class="fun-menu d-flex align-items-center justify-content-center grey-btn share-btn">
                <i class='icon-share-07 custom-share'></i>
              </div>

              <li style="--i:2;">
                <!-- WhatsApp -->
                <a href="https://api.whatsapp.com/send?text=Confira%20este%20conteúdo:%20{{ urlencode(request()->fullUrl()) }}"
                  target="_blank"
                  class="grey-btn share-btn">
                  <ion-icon name="logo-whatsapp"></ion-icon>
                </a>
              </li>

              <li style="--i:3;">
                <!-- Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                  target="_blank"
                  class="grey-btn share-btn">
                  <ion-icon name="logo-facebook"></ion-icon>
                </a>
              </li>


              <li style="--i:4;">
                <!-- Twitter -->
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text=Confira%20este%20conteúdo!"
                  target="_blank"
                  class="grey-btn share-btn">
                  <ion-icon name="logo-twitter"></ion-icon>
                </a>
              </li>

              <li style="--i:5;">
                <!-- Área de Transferência -->
                <button onclick="copyToClipboard('{{ request()->fullUrl() }}')"
                  class="grey-btn share-btn">
                  <ion-icon name="copy-outline"></ion-icon>
                </button>
              </li>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>