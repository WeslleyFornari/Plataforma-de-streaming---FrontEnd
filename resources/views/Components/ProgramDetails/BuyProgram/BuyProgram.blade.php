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
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class='px-4 py-2'>
      <div class='p-4 program-details-btn-style'>
        <div class='row align-items-center justify-content-center'>

          <div class='col-6 text-center border-right'>
            <div class='row align-items-center justify-content-center'>

              <p class='col-12 m-0 price-description'>Individual</p>
              <p class='col-12 m-0 my-2 price-tag'>{{getMoney($episode->price)}}</p>
              <p class='col-12 m-0 price-description'>R$</p>

              <div class='col-12'>
                <a href="{{route('payment.store', ['id' => $episode->id , 'type' => 'episode'])}}"
                  class='mt-2 black-btn d-flex align-items-center justify-content-center'
                  type='submit'>
                  Comprar
                </a>
              </div>
            </div>
          </div>

          <div class='col-6 text-center'>
            <div class='row align-items-center justify-content-center'>

              <p class='col-12 m-0 price-description'>Assinatura</p>
              <p class='col-12 m-0 my-2 price-tag'>{{getMoney($activePlan->monthly_price)}}<span>/mês</span></p>
              <p class='col-12 m-0 price-description'>R$</p>

              <div class='col-12'>
                <a href="{{route('payment.store', ['id' => $activePlan->id , 'type' => 'plan'])}}"
                  type='submit'
                  class='mt-2 yellow-btn d-flex align-items-center justify-content-center'>
                  Assinar
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>