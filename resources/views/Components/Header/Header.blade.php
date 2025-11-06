<header>
  <div class="container">
    <div class="row align-items-center justify-content-between">

      <div class="col-6 col-sm-7 col-lg-auto">
        <div class='row align-items-center justify-content-start'>

          <div class='col-auto'>
            <a href="{{route('home')}}" class="logo">
              <img src="{{asset('assets/img/logo.svg')}}" alt="">
            </a>
          </div>

            <div class="col-auto">
              <nav id="menu">
                <ul class='m-0'>
                  <li><a href="{{route('home')}}">Início</a></li>
                </ul>
              </nav>
            </div>
        </div>
        </div>

        <div class=" col-6 col-sm-5 col-lg-auto ">
          <div class="area-user">
            <!-- <div class="comp-idioma">

              <a href="" class="btn-idioma">PT</a>
              <dl class="list-idioma">
                <dd><a href="">EN</a></dd>
              </dl>
            </div> -->

            @include('Components.Dropdowns.UserDropdown.UserDropdown')
          </div>
        </div>
      </div>
    </div>
</header>