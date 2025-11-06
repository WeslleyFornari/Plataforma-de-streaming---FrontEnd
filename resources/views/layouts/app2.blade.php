<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>BeeFlix</title>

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

  @include('include._vite')


  <!-- Meta Tags para Redes Sociais -->
<meta property="og:title" content="BeeFlix - @yield('page-title')">
<meta property="og:description" content="@yield('page-description')">
<meta property="og:image" content="@yield('page-img', asset('assets/img/cover.jpg'))">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="@yield('page-url', url()->current())">
<meta property="og:type" content="website">
<meta property="og:site_name" content="BeeFlix">


  @yield('styles')
  @stack('styles')
</head>

<body>
  <div class='all'>

    @include('Components.Header.Header')

    @yield('banner')

    @yield('content')
    
    @include('Components.Footer.Footer')
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
    crossorigin="anonymous"></script>
  
  <script src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
  <script src="{{asset('vendor/slick-1.8.1/slick.js')}}"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script><!-- Custom Javascript -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  @yield('scripts')
  @stack('scripts')

  <script>
  $(document).ready(function() {

// MASCARAS
    var SPMaskBehavior = function (val) {
      return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    },
    spOptions = {
      onKeyPress: function(val, e, field, options) {
          field.mask(SPMaskBehavior.apply({}, arguments), options);
        }
    };

    $('.phoneMask').mask(SPMaskBehavior, spOptions);
    $('.moneyMask').mask("#.##0,00", {reverse: true});
    $('.cepMask').mask('00000-000');
    $('.cpfMask').mask('000.000.000-00', {reverse: true});
    $('.cnpjMask').mask('00.000.000/0000-00', {reverse: true});
    $('.creditCardMask').mask('0000 0000 0000 0000');
    $('.expirationDateMask').mask('00/00');
    $('.celMask').mask('(00) 00000-0000');

    
      $('#banner').slick({
        prevArrow: '<button type="button" class="slick-custom-prev"><i class="icon-chevron-left"></i></button>',
        nextArrow: '<button type="button" class="slick-custom-next"><i class="icon-chevron-right"></i></button>',
        autoplay: true,
        arrows: true,
      });

      $('.lista-carrossel').slick({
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
    });

</script>

</body>

</html>