<div class="col-12 col-sm-4 mb-3" id="card_resumo">
            <input type="hidden" name="discount_amount" value="{{$transaction->discount_amount}}">
            <input type="hidden" name="coupon_id" value="{{$transaction->coupon?->coupon->id}}">
            <input type="hidden" name="amount" id="amount" value="{{$transaction->amount}}">
            <input type="hidden" name="net_amount" id="net_amount" value="{{$transaction->net_amount}}">
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-auto col-12">
                            <h5>Resumo da compra</h5>
                        </div>
                        <!-- <div class="col text-sm-end">
                            <h5>transaction # </h5>
                        </div> -->
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($transaction->episode_id)
                        <div class="col">
                            <div class="align-content-center align-items-center d-flex">
                                <img src="{{$transaction->episode->mediaDesktop->fullpatch()}}" alt=" {{$transaction->episode->title}}" class="img-episode">
                                <p class="mb-0 ps-3">{{$transaction->episode->title}}</p>
                            </div>
                        </div>
                        @elseif($transaction->plan_id)
                        <div class="col">
                            <div class="align-content-center align-items-center d-flex">
                                <p class="mb-0 ps-3">{{$transaction->plan->name}}</p>
                            </div>
                        </div>
                        @endif
                        <div class="col-auto text-end">
                            @if($transaction->coupon?->coupon->id)
                                <span class="valor" id="textvalorTotal"><s>{{getMoney($transaction->amount)}}</s></span>
                                <div id="valor_desconto">{{getMoney($transaction->net_amount)}}</div>
                            @else
                                <span class="valor" id="textvalorTotal">{{getMoney($transaction->net_amount)}}</span>
                                <div id="valor_desconto"></div>
                            @endif
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <strong class="m-0">Total</strong>
                        </div>
                        <div class="col-auto text-end">
                            <strong> <span class="valor" id="textTotal">{{getMoney($transaction->net_amount)}}</span></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>