@extends('layouts.app')
@section('content')

<div class="container mt-5 mb-5" id="cart">
    @if ($transaction->status != 'completed')
    <form action="#" method="post" name="formCartaoCredito">
        <input type="hidden" name="net_amount" id="net_amount" value="{{$transaction->net_amount}}">
        @CSRF
        <div class="row justify-content-center mt-5 pt-5" id="forma-pagamento-card">
            <div class="col-12 col-sm-8">
                <div class="card">
                    <div class="icon-pagamento">
                        <i class="icon-credit-card-02"></i>
                    </div>
                    <div class="card-body">
                        <div class="row mt-5 text-center text-sm-left">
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
                            <div class="col-sm col-12 text-sm-end text-center">
                                <div class="valor">
                                {{getMoney($transaction->net_amount)}}
                                </div>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-sm col-12">
                                <label for="">Nome impresso no cartão</label>
                                <input type="text" class="form-control required" name="nomeCartao" id="nomeCartao" required>
                            </div>
                            <div class="col-sm col-12">
                                <label for="">Número do cartão</label>
                                <input type="text" class="form-control creditCardMask required" name="numeroCartao" id="numeroCartao" required>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-sm col-6">
                                <label for="">Validade</label>
                                <input type="text" class="form-control expirationDateMask required" name="expDateCartao" id="expDateCartao" required placeholder="00/00">
                            </div>
                            <div class="col-sm col-6">
                                <label for="">CVV</label>
                                <input type="text" class="form-control" name="ccvCartao" id="ccvCartao" maxlength="4" required>
                            </div>
                            <div class="col">
                                <label for="">Parcela</label>
                                <select name="installments" id="installments" class="form-select required" required>
                                    <option value="1" checked>1 vez (à vista)</option>
                                    <option value="2">2 parcelas</option>
                                    <option value="3">3 parcelas</option>
                                    <option value="4">4 parcelas</option>
                                    <option value="5">5 parcelas</option>
                                    <option value="6">6 parcelas</option>
                                    <option value="7">7 parcelas</option>
                                    <option value="8">8 parcelas</option>
                                    <option value="9">9 parcelas</option>
                                    <option value="10">10 parcelas</option>
                                    <option value="11">11 parcelas</option>
                                    <option value="12">12 parcelas</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-12 mb-2">
                                <strong>Endereço fatura do cartão</strong>
                            </div>
                            <div class="col-auto">
                                    <i class="icon-marker-pin-01 fa-2x"></i>
                            </div>
                            <div class="col-10">
                                <div class="row ">
                                    <div class="col-12 col-sm-4">
                                        <label for="">CEP</label>
                                        <input type="text" class="form-control cepMask cep-input required" name="cep" required id="cep">
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label for="">Endereço</label>
                                        <input type="text" class="form-control required" name="endereco" required id="endereco"> 
                                    </div>
                                    <div class="col-12 col-sm-2">
                                        <label for="">Número</label>
                                        <input type="text" class="form-control required" name="numero" required id="numero">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-sm-4">
                                        <label for="">Bairro</label> 
                                        <input type="text" class="form-control required" name="bairro" required id="bairro">
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <label for="">Cidade</label>
                                        <input type="text" class="form-control required" name="cidade" required id="cidade">
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <label for="">Estado</label>
                                        <!-- <input type="text" class="form-control" name="estado" required id="estado"> -->
                                        <select name="estado" class="form-select required" required id="estado"> 
                                            @foreach (estados() as $sigla => $estado)
                                                <option value="{{ $sigla }}">{{ $sigla }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="pais" id="pais" value="BR">
                                    </div>
                                    <!-- <div class="col-12 col-sm-2">
                                        <label for="">País (Sigla)</label>
                                        <input type="text" class="form-control" name="pais" required id="pais">
                                        <select name="pais" class="form-select required" required id="pais">
                                            <option value="">Selecione um País</option>
                                        </select>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                        <div id="error-message-box" class="alert alert-danger d-none mb-0 pb-0 mt-2" role="alert">
                            <ul id="error-list" class="p-0"></ul>
                        </div>
                        <div class="row mt-5 justify-content-center">
                            <div class="col-sm-6 col-12 text-center">
                                <button class="btn btn-success btn-lg w-100 p-3" id="bnt-pagamento">Pagar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @endif
    <div class="row justify-content-center mt-5 pt-5" id="pagamento-feito" @if ($transaction->status != 'completed') style="display:none" @endif>
        <div class="col-12 col-sm-8">
            <div class="card">
                <div class="card-body">
                    <div class="row mt-5">
                        <div class="col">
                            <h4> <i class="icon-file-02"></i> O Pagamento do seu Pedido já foi realizado </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
    pais();
    function pais(){
        fetch('https://restcountries.com/v3.1/all?lang=pt')
            .then(response => response.json())
            .then(countries => {
                const select = document.querySelector('#pais_outro');
                
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.cca2; 
                    option.textContent = `${country.cca2}`;
                    select.appendChild(option);
                });
            })
            .catch(error => console.error('Erro ao buscar países:', error));
        fetch('https://restcountries.com/v3.1/all?lang=pt')
            .then(response => response.json())
            .then(countries => {
                const select = document.querySelector('#pais');
                
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.cca2; 
                    option.textContent = `${country.cca2}`;
                    select.appendChild(option);
                });
            })
            .catch(error => console.error('Erro ao buscar países:', error));
    }

    function buscaCep(cep) {
        $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {
        if (dados.erro) {
            var el = $(document).find('.cep-input');
            el.after('<span class="error" style="color: red;">CEP não encontrado!</span>');
        } else {
            $("input[name='endereco']").val(dados.logradouro);
            $("input[name='bairro']").val(dados.bairro);
            $("input[name='cidade']").val(dados.localidade);
            $("select[name='estado']").val(dados.uf);
            $("select[name='pais']").val('BR');
        }
        }).fail(function () {
            alert("Erro ao buscar CEP. Tente novamente.");
        });
    }
    $("body").on('change', '.cep-input', function() {
        buscaCep($(this).val())
    });

    $(document).ready(function() {
        $('.moneyMask').mask("#.##0,00", {reverse: true});
        $('.cepMask').mask('00000-000');
        $('.creditCardMask').mask('0000 0000 0000 0000');
        $('.expirationDateMask').mask('00/00');
        $('.celMask').mask('(00) 00000-0000');
        $('.numberMask').mask('###0', {reverse: true});
    });

    $("body").on('click', '#bnt-pagamento', function (e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var formData = getRequestPayload();

        if (!validatePaymentInfos()) {
            return;
        }

        $.ajax({
            type: "POST",
            url: "https://admin.beeflix.com.br/api/pagamento",
            data: JSON.stringify(formData),
            contentType: 'application/json',
            success: function (response) {
                swal({
                    title: "Parabéns",
                    text: "Pagamento efetuado com sucesso!",
                    icon: "success",
                }).then(function () {
                    $('#forma-pagamento-card').css('display', 'none');
                    $('#pagamento-feito').css('display', 'block');
                    var url = '{{route("payment.finish", $transaction->id)}}';
                    $.get(url, function (data) {
                        window.location.href = data;   
                    });  
                });
            },
            error: function (xhr, status, error) {
                handlePaymentError(xhr);
            }
        });
    });

    function getRequestPayload() {
        var endereco = $("input[name='endereco']").val();
        var bairro = $("input[name='bairro']").val();
        var cidade = $("input[name='cidade']").val();
        var estado = $("select[name='estado']").val();
        var cep = $("input[name='cep']").val();
        var numero = $("input[name='numero']").val();
        var validade = $("input[name='expDateCartao']").val();
        var [mes, ano] = validade.split('/');

        ano = "20" + ano;

        var rua = endereco + ', ' + numero;

        var plan = '{{$transaction->plan_id}}'
        return {
            order_id: '{{$transaction->id}}',
            user_id: '{{$transaction->user_id}}',
            ...(plan ? { plan_id: plan } : { episode_id: '{{$transaction->episode_id}}' }),
            tipoPagamento: "cartao",
            amount: '{{$transaction->amount}}',
            quantity: 1,
            payments: [
                {
                    credit_card: {
                        card: {
                            billing_address: {
                                line_1: rua,
                                zip_code: cep,
                                city: cidade,
                                state: estado,
                                country: "BR"
                            },
                            number: $("input[name='numeroCartao']").val(),
                            holder_name: $("input[name='nomeCartao']").val(),
                            exp_month: mes,
                            exp_year: ano,
                            cvv: $("input[name='ccvCartao']").val()
                        },
                        operation_type: "default",
                        installments: $("select[name='installments']").val(),
                        statement_descriptor: "Minha Loja"
                    },
                    payment_method: "credit_card"
                }
            ]
        };
    }

    function handlePaymentError(xhr) {
        $('#error-list').empty();
        $('#error-message-box').removeClass('d-none');

        if (xhr.status === 500) {
            $('#error-list').append('<li>Oops! Ocorreu um erro no servidor. Tente novamente mais tarde.</li>');
            swal({
                title: "Oops!",
                text: "Ocorreu um erro no servidor. Tente novamente mais tarde.",
                icon: "error",
            });
        } else {
            let errorMessage = xhr.responseJSON && xhr.responseJSON.errors
                ? Object.values(xhr.responseJSON.errors).flat().join('<li></li>')
                : "Ocorreu um erro em sua transação, tente novamente mais tarde!";
            
            $('#error-list').append('<li>' + errorMessage + '</li>');
        }
        $('html, body').animate({
            scrollTop: $('#forma-pagamento-card').offset().top
        }, 500);
    }

    function validatePaymentInfos(){
    $(".form-control").removeClass("is-invalid");

        var isValid = true;
        $(".required").each(function() {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass("is-invalid");
            }
        });

        console.log(isValid);

        return isValid;
    }


</script>
@endsection