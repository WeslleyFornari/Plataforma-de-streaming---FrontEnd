<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>BeeFlix - @yield('page-title')</title>

  <link rel="apple-touch-icon" sizes="57x57" href="{{asset('assets/img/favicon/apple-icon-57x57.png')}}">
  <link rel="apple-touch-icon" sizes="60x60" href="{{asset('assets/img/favicon/apple-icon-60x60.png')}}">
  <link rel="apple-touch-icon" sizes="72x72" href="{{asset('assets/img/favicon/apple-icon-72x72.png')}}">
  <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/favicon/apple-icon-76x76.png')}}">
  <link rel="apple-touch-icon" sizes="114x114" href="{{asset('assets/img/favicon/apple-icon-114x114.png')}}">
  <link rel="apple-touch-icon" sizes="120x120" href="{{asset('assets/img/favicon/apple-icon-120x120.png')}}">
  <link rel="apple-touch-icon" sizes="144x144" href="{{asset('assets/img/favicon/apple-icon-144x144.png')}}">
  <link rel="apple-touch-icon" sizes="152x152" href="{{asset('assets/img/favicon/apple-icon-152x152.png')}}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{asset('assets/img/favicon/apple-icon-180x180.png')}}">
  <link rel="icon" type="image/png" sizes="192x192" href="{{asset('assets/img/favicon/android-icon-192x192.png')}}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{asset('assets/img/favicon/favicon-32x32.png')}}">
  <link rel="icon" type="image/png" sizes="96x96" href="{{asset('assets/img/favicon/favicon-96x96.png')}}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/img/favicon/favicon-16x16.png')}}">
  <link rel="manifest" href="{{asset('assets/img/favicon/manifest.json')}}">
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="msapplication-TileImage" content="{{asset('assets/img/favicon/ms-icon-144x144.png')}}">
  <meta name="theme-color" content="#ffffff">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link href="{{url('vendors/fontawesome-free-6.6.0-web/css/all.css')}}" rel='stylesheet'>
  <link rel="stylesheet" href="{{asset('vendor/slick-1.8.1/slick.css')}}">
  <link rel="stylesheet" href="{{asset('vendor/slick-1.8.1/slick-theme.css')}}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js@1.12.0/src/toastify.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/plyr@3.7.2/dist/plyr.css" />

  <!-- @vite(['resources/scss/app.scss', 'resources/js/app.js']) -->

  @include('include._vite')

    <meta property="og:title" content="BeeFlix - @yield('page-title')">
    <meta property="og:description" content="@yield('page-description','Assista entrevistas exclusivas com Amaury Jr. no Beeflix, o streaming que traz conteúdo de qualidade, entretenimento e grandes personalidades em destaque. Não perca!')">
    <meta property="og:image" content="@yield('page-img', asset('assets/img/cover.jpg'))">
    <meta property="og:url" content="@yield('page-url', url()->current())">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="BeeFlix">

  @stack('styles')

  <style>
    .loader-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.7);
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .spinner {
      border: 8px solid #f3f3f3;
      border-top: 8px solid #dc3545;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    .plyr__control--overlaid {
      background: red !important
    }

    .plyr__control:hover {
      background: red !important
    }

    .plyr--full-ui input[type=range] {
      color: red !important;
    }

    .plyr__menu__container .plyr__control[role=menuitemradio][aria-checked=true]:before {
      background: red !important;
    }

    .plyr--video .plyr__control.plyr__tab-focus,
    .plyr--video .plyr__control:hover,
    .plyr--video .plyr__control[aria-expanded=true] {
      background-color: red !important;
    }

    .plyr__controls {
      position: fixed !important;
      bottom: 0 !important;
    }

    .full-screen-player {
      width: 100%;
      height: 100vh;
      object-fit: cover;
      background-color: black;
    }

    * {
  /* Configurable variables */
  --menu-size-raw: 200; /* default 280 */
  --share-wheel-slots: 8; /* default 8 */
  --slot-size-scale: 1; /* default 1 */

  /* Calculated variables */
  --menu-size: calc(var(--menu-size-raw) * 1px);
  --slot-size: calc((var(--menu-size) / 14) * 3 * var(--slot-size-scale));
  --icon-scale: calc(var(--menu-size-raw) / 280 * var(--slot-size-scale));

  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

.menu {
  position: relative;

  display: flex;
  align-items: center;
  justify-content: center;

  width: var(--menu-size);
  height: var(--menu-size);
}
/* .menu .toggle {
  position: relative;
  height: var(--slot-size);
  width: var(--slot-size);
  background: #fff;
  border-radius: 50%;
  box-shadow: 0 3px 4px rgba(0, 0, 0, 0.15);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #333;
  font-size: 2rem;
  cursor: pointer;
  transition: 1.25s;
  z-index: 5;
} */
.menu.active .fun-menu {
  box-shadow: 0 0 10px #fff;

  transform: rotate(360deg);
  transition: 0.3s ease-in-out;
}
.menu li {
  list-style: none;

  position: absolute;
  left: 0;

  scale: 0;
  transition: 0.5s;
  transform: rotate(calc((360deg / var(--share-wheel-slots)) * var(--i)));
  transform-origin: calc(var(--menu-size) / 2);
  transition-delay: calc(0.05s * var(--i));
}

.menu.active li {
  scale: 1;
}

.menu li a {
  display: flex;
  align-items: center;
  justify-content: center;
  
  font-size:  2rem;

  transform: rotate(calc((360deg / var(--share-wheel-slots)) * var(--i) * -1));
  transition: 0.5s;
}

.menu ion-icon {
  scale: var(--icon-scale);
}

.menu li:hover a {
  font-size: 2.5rem;
}
</style>
  @yield('styles')
</head>

<body>
  <div class='all'>

    @include('Components.Header.Header')
    @include('Components.Sidebar.Menu.Menu')

    @yield('banner')

    @yield('content')

    @include('Components.Footer.Footer')
  </div>

  <div id="ajax-loader" style="display: none;">
    <div class="loader-overlay">
      <div class="spinner"></div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
  <script src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>


  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>

  <script src="{{asset('vendor/slick-1.8.1/slick.js')}}"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script><!-- Custom Javascript -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/plyr@3.7.2/dist/plyr.polyfilled.js"></script>

  <script src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>


  @stack('scripts')

  <script>

    // Ativador do share menu
  $(document).on("click", ".fun-menu", function () {
      $(".menu").toggleClass("active");
  });

  // funcao do item de copia de url do share menu
  function copyToClipboard(url) {
    navigator.clipboard.writeText(url)
      .then(() => {
        Swal.fire({
          icon: 'success',
          title: 'Sucesso',
          text: "Link copiado para a área de transferência!",
          toast: true,
          position: 'top-end',
          timer: 1500,
          showConfirmButton: false
      });
      })
      .catch(err => {
        console.error("Erro ao copiar o link: ", err);
      });
  }


    var SPMaskBehavior = function(val) {
      return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    };

    var spOptions = {
      onKeyPress: function(val, e, field, options) {
        field.mask(SPMaskBehavior.apply({}, arguments), options);
      }
    };

    $(document).ready(function() {

      $('.phoneMask').mask(SPMaskBehavior, spOptions);
      $('.moneyMask').mask("#.##0,00", {
        reverse: true
      });
      $('.cepMask').mask('00000-000');
      $('.cpfMask').mask('000.000.000-00', {
        reverse: true
      });
      $('.cnpjMask').mask('00.000.000/0000-00', {
        reverse: true
      });
      $('.celMask').mask('(00) 00000-0000');
      $('.numberMask').mask('###0', {
        reverse: true
      });

    });
    @if (!request()->is('episode/details/*'))
    $(document).ajaxStart(function() {
        $("#ajax-loader").fadeIn();
    });

    $(document).ajaxStop(function() {
      $("#ajax-loader").fadeOut();
    });
    @endif

    $(document).ready(function() {
      $('#banner').slick({
        prevArrow: '<button type="button" class="slick-custom-prev"><i class="icon-chevron-left"></i></button>',
        nextArrow: '<button type="button" class="slick-custom-next"><i class="icon-chevron-right"></i></button>',
        autoplay: true,
        arrows: true,
        dots: true,
      });

      $('.lista-carrossel-').slick({
        arrows: false,
        dots: false,
        infinite: false,
        speed: 300,
        slidesToShow: 6,
        slidesToScroll: 1,
        centerPadding: '20px', // Ajuste conforme o desejado
        centerMode:true,
        responsive: [{
            breakpoint: 1024,
            settings: {
              slidesToShow: 3,
              slidesToScroll: 3,
              infinite: true,
            }
          },
          {
            breakpoint: 600,
            settings: {
              slidesToShow: 2,
              slidesToScroll: 2,
              infinite: true,
            }
          },
          {
            breakpoint: 480,
            settings: {
              slidesToShow: 1,
              slidesToScroll: 1,
              infinite: true,
              centerMode:true,
              centerPadding: '30px', // Ajuste conforme o desejado
              slidesToShow: 1        // Mantém apenas 1 item visível no centro
            }
          }
        ]
      });
    });

    $('body').on('click', '.sidebar-btn', function(event) {
      const sidebarId = event.target.getAttribute('data-sidebar');
      const sidebar = document.getElementById(sidebarId);

      if (window.innerWidth <= 992 && sidebar) {
        openOrCloseSidebar();
      } else {
        window.location.href = "{{route('account.profile')}}";
      }
    })

    $('body').on('click', '.sidebar-close', function(event) {
      openOrCloseSidebar();
    })

    function openOrCloseSidebar() {
      if ($('#sidebar').hasClass('collapsed')) {
        sidebar.classList.remove('collapsed');
        sidebar.classList.add('expanded');
      } else {
        sidebar.classList.remove('expanded');
        sidebar.classList.add('collapsed');
      }
    }
    $("body").on('click', '.btnLogado', function(e) {
      e.preventDefault();
      $(this).siblings('dl').toggleClass('active')
      $(this).toggleClass('active')
    })

    function getMoney(numero) {
      return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
      }).format(numero).replace('R$', '');
    }

// Form Store Feedback
      $("body").on('submit', '#formStore', function(e) {

    e.preventDefault();
    $("span.error").remove()

    $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),

      success: function(data) {

        console.log(data);

        swal('Obrigado por sua opinião!').then(function() {

          location.reload();
        });
        $("#formStore")[0].reset();
        $(".disabled").remove();
      },

      error: function(err) {
        console.log(err);

      }
    })
    })


// Form Store Contact
    $("body").on('submit', '#formStore2', function(e) {

    e.preventDefault();
    $("span.error").remove()

    $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),

      success: function(data) {

        console.log(data);

        swal('Obrigado! Em breve entraremos em contato.').then(function() {

          location.reload();
        });
        $("#formStore2")[0].reset();
        $(".disabled").remove();
      },

      error: function(err) {
        console.log(err);

      }
    })
    })
  </script>
  @yield('scripts')
</body>

</html>