@extends('layouts.app')

@section('assets')
@endsection


@section('content')

<div class="container mt-5" id="cart">
    <div class="row mt-3">
        <div class="row">
            <div class="col">
                <h4>Revise e confirme sua compra
                </h4>
            </div>
        </div>
        <div class="col-12 col-sm-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-auto">
                            <i class="icon-credit-card-02 fa-2x"></i>
                        </div>
                        <div class="col">
                            <label id="formapagamento">
                                Cartão de Crédito<br>
                                Você pagará R$ {{getMoney($transaction->net_amount)}} em até 12 vezes
                                <!-- <b>Nós não reservamos o item até que o pagamento seja aprovado. Não perca tempo!</b> -->
                            </label>
                        </div>
                    </div>
                </div>  
            </div>
            <div class="row">
                <div class="col">
                    <h6>Cupom</h6>
                </div>
            </div>
            <div class="card mb-3" id="card_Cupom">
                <div class="card-body">
                    <fieldset id="formCupom">
                    @csrf
                        <input type="hidden" name="transaction" value="{{$transaction->id}}">
                        <input type="hidden" name="amount" id="" value="{{$transaction->amount}}">
                        <div class="row">
                            <div class="col-sm-8 col-12 mb-3">
                                <input type="text" class="form-control text-uppercase" name="coupon" value="{{$transaction->coupon?->coupon->code}}">
                            </div>
                            <div class="col-sm-4 col-12 mb-3">
                                <button class="btn btn-primary w-100" id="cupomCalcular">Inserir</button>
                            </div>
                            <div class="" id="cupomview"></div>
                        </div>
                    </fieldset>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <h6>Informações do Usuário
                    </h6>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">  
                    <div class="row">
                    <div class="col-auto">
                            <i class="icon-file-02 fa-2x"></i>
                    </div>
                    <div class="col">
                            <div class="text-info">{{$transaction->user?->name}}</div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        @include('pages.Payment._resume')
    </div>
    <div class="row mt-3 justify-content-between my-3">
        <div class="col-4">
            <a href="{{route('payment.data' , $transaction->token)}}" class="btn btn-secondary btn-lg w-100 h-100 pt-3">Voltar</a>
        </div>
        <div class="col-4 text-end">
            <button type="button" class="btn btn-primary btn-lg w-100" id="bnt-continuar">Continuar</button>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $("body").on('click', '#bnt-continuar', function(e) {
        e.preventDefault();
        var net_amount = parseFloat($('input[name="net_amount"]').val());

        if(net_amount != 0){
            window.location.href = '{{route("payment.cart", $transaction->token)}}';     
        }
        else{
            var url = '{{route("payment.finish", $transaction->id)}}';
            $.get(url, function (data) {
                window.location.href = data;   
            });  
        }
    });


    $("body").on('click', '#cupomCalcular', function (e) { 
        e.preventDefault();
        coupon();
    });

    function coupon() {
    $("span.error").remove();
    $("span.success").remove();

    const valor_desconto = document.querySelector('#valor_desconto');
    valor_desconto.innerHTML = ``;

    $.ajax({
        type: "POST",
        url: "{{route('payment.SearchCoupon')}}",
        data: $("#formCupom").serialize(),
        success: function (data) {
            $("#formCupom").append('<span class="success" style="font-size: 12px; color: green">Cupom aplicado com sucesso!</span>');

            const desconto = parseFloat(data.discount_amount);
            const valorLiquido = parseFloat(data.net_amount);

            const valor_total_produtoTxt = document.querySelector('#textvalorTotal');
            valor_total_produtoTxt.innerHTML = `<s>${getMoney("{{$transaction->amount}}")}</s>`;

            valor_desconto.innerHTML = `${getMoney(valorLiquido)}`;

            $('input[name="discount_amount"]').val(desconto);
            $('input[name="net_amount"]').val(valorLiquido);

            $('input[name="coupon"]').val(data.coupon.code);
            $('input[name="coupon_id"]').val(data.coupon.id);

            const valorTotalText = document.querySelector('#textTotal');
            valorTotalText.innerHTML = `${getMoney(valorLiquido)}`;

            const formapagamento = document.querySelector('#formapagamento');
            formapagamento.innerHTML = `Cartão de Crédito<br>Você pagará ${getMoney(valorLiquido)} em até 12 vezes`;
        },
        error: function (xhr, status, error) {
            console.log("Erro ao aplicar o cupom");

            $("span.success").remove();
            const coupon = $('input[name="coupon"]').val();

            if (coupon) {
                const errorMessage = xhr.responseJSON ? xhr.responseJSON.error : 'Erro ao aplicar o cupom';
                $("#formCupom").append('<span class="error" style="font-size: 12px; color: red">' + errorMessage + '</span>');

                $('input[name="net_amount"]').val("{{$transaction->amount}}");
                $('input[name="discount_amount"]').val('');

                valor_desconto.innerHTML = ``;

                const valor_total_produtoTxt = document.querySelector('#textvalorTotal');
                valor_total_produtoTxt.innerHTML = `${getMoney({{$transaction->amount}})}`;

                const valorTotalText = document.querySelector('#textTotal');
                valorTotalText.innerHTML = `${getMoney({{$transaction->amount}})}`;
            }
        }
    });
}
</script>
@endsection