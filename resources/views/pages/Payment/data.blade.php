@extends('layouts.app')
@section('styles')
<style>
    .swal-button{
        background-color: red;
        border: none;
    }
    .swal-button:focus {
        outline: none;
        box-shadow: 0 0 0 0;
    }
    .swal-button:hover{
        transition: .3s ease-in-out;
        box-shadow: 0 0 10px red;
        background-color: red !important;
    }

    #cart .btn-primary:hover{
        transition: .3s ease-in-out;
        box-shadow: 0 0 10px red;
    }

    #cart .btn-outline-primary {
        --bs-btn-color: red;
        --bs-btn-border-color: red;
        --bs-btn-hover-color: #fff;
        --bs-btn-hover-bg: red;
        --bs-btn-hover-border-color: red;
        --bs-btn-focus-shadow-rgb: 13, 110, 253;
        --bs-btn-active-color: #fff;
        --bs-btn-active-bg: red;
        --bs-btn-active-border-color: red;
        --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, .125);
        --bs-btn-disabled-color: red;
        --bs-btn-disabled-bg: transparent;
        --bs-btn-disabled-border-color: red;
        --bs-gradient: none;
    }
</style>
@endsection
@section('content')

<div class="container" id="cart">
    @if ($transaction->user_id)
    <form action="{{route('payment.storeData', $transaction->id)}}" id="formDados" method="POST" enctype="multipart/form-data">
        @csrf
    @else
    <form action="{{ route('register') }}" id="formCriarConta" method="POST" enctype="multipart/form-data">
        @csrf
    @endif
        <div class="row">
            <div class="col-12 col-sm-8 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h5>Dados Pessoais</h5>
                    </div>
                    <div class="card-body">
                        @if (!$transaction->user_id)
                        <div class="row">
                            <div class="col">
                                <a href="#" class="btn btn-outline-primary p-3 px-5 login">Já tenho cadastro</a>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-12 col-sm-12">
                                <label for="">Nome completo</label>
                                <input type="text" name="name" class="form-control" value="{{$transaction->user?->name}}" @if ($transaction->user_id) disabled @endif>
                            </div>
                            <div class="col-12">
                                <label for="">E-mail</label>
                                <input type="email" class="form-control" name="email" value="{{$transaction->user?->email}}" @if ($transaction->user_id) disabled @endif>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @if(!$transaction->user_id)
                <div class="card mt-3">
                        <div class="card-header">
                            <h5>Dados de Acesso</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-12">
                                    <label for="">Nome completo</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-12">
                                    <label for="">E-mail*</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12 col-sm-6">
                                    <label for="">Senha*</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="">Confirmar senha*</label>
                                    <input type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>
                        </div>
                </div>
                @endif
                @if(!$transaction->user?->document || !$transaction->user?->mobile_phone)
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5>Finalize o cadastro para concluir seu pagamento de forma rápida e segura</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <label for="">CPF</label>
                                    <input type="text" name="document" id="document" class="form-control cpfMask" value="{{$transaction->user?->document}}">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="">Telefone</label>
                                    <input type="text" class="form-control phoneMask" name="mobile_phone" value="{{$transaction->user?->mobile_phone}}">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            @include('pages.Payment._resume')
        </div>
        <div class="row mt-3 justify-content-between my-3">
            <div class="col-4">
                <a href="{{url()->previous()}}" class="btn btn-secondary btn-lg w-100 h-100 pt-3">Voltar</a>
            </div>
            @if (!Auth::user()?->hasActiveSignature())
            <div class="col-4 text-end">
                <button type="submit" class="btn btn-primary btn-lg w-100">Continuar</button>            
            </div>
            @endif
        </div>
    </form>
</div>

<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modal-login">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Acessar </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="cart" style="margin-top: 5px !important">
                <!-- Formulario -->
                <form action="{{ route('payment.storeLogin') }}" id="formStore" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                    @csrf
                    <div id="errorContainer" style="color: red"></div>
                    <div class="col-sm-10 col-12 mb-3">
                        <label for="login">Email</label>
                        <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="col-sm-10 col-12 mb-3">
                        <label for="senha">Senha</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    @if (Route::has('password.email'))
                        <a class='' href="{{ route('password.email') }}">
                            <span>Esqueceu sua senha?</span>
                        </a>
                    @endif

                    <div class="mt-sm-4">
                        <button class="btn btn-primary px-4">Entrar</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    plano();

    function plano() {
        
        var user = '{{ Auth::user() }}';
        if (user) {
            var subscription = '{{ Auth::user()?->hasActiveSignature() }}';
            if (subscription) {
                swal({
                    title: "Você já possui uma assinatura ativa e tem acesso completo a todos os recursos da nossa plataforma.",
                    icon: "info",
                    buttons: {
                        home: {
                            text: "Voltar para Home",
                            value: "home",
                        },
                    }
                }).then((value) => {
                    if (value === "home") {
                        window.location.href = '{{route('home')}}';
                    }
                });
            }
        }
    }

    $('#document').on('change', function() {

        var cpfInput = this.value;

        if (validaCPF(cpfInput)) { 

            return true

        } else {

            swal({
                title: "CPF inválido!",
                icon: "error",
                }).then(function() {
            
                    $('#document').val('');
                });
        }
    });

    function validaCPF(cpf) {
        var Soma = 0
        var Resto

        var strCPF = String(cpf).replace(/[^\d]/g, '')

        if (strCPF.length !== 11)
        return false

        if ([
        '00000000000',
        '11111111111',
        '22222222222',
        '33333333333',
        '44444444444',
        '55555555555',
        '66666666666',
        '77777777777',
        '88888888888',
        '99999999999',
        ].indexOf(strCPF) !== -1)
        return false

        for (i=1; i<=9; i++)
        Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (11 - i);

        Resto = (Soma * 10) % 11

        if ((Resto == 10) || (Resto == 11)) 
        Resto = 0

        if (Resto != parseInt(strCPF.substring(9, 10)) )
        return false

        Soma = 0

        for (i = 1; i <= 10; i++)
        Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (12 - i)

        Resto = (Soma * 10) % 11

        if ((Resto == 10) || (Resto == 11)) 
        Resto = 0

        if (Resto != parseInt(strCPF.substring(10, 11) ) )
        return false

        return true
    }

    $("#formCriarConta").submit(function (e) {
        e.preventDefault();
        $("span.error").remove();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                // $("#formCriarConta")[0].reset();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: '{{route("payment.storeData", $transaction->id)}}',
                    data: $("#formCriarConta").serialize(),
                    success: function (data) {
                        window.location.href = '{{ route("payment.resume", $transaction->token) }}';
                    },
                    error: function (err) {
                        if (err.status == 422) { 
                            $('#success_message').fadeIn().html(err.responseJSON.message);
                            $.each(err.responseJSON.errors, function (i, error) {
                                var el = $(document).find('[name="' + i + '"]');
                                el.after($('<span class="error" style="color: red;">' + error[0] +'</span>'));
                            });
                        }
                    }
                });
            },
            error: function (err) {
                if (err.status == 422) { 
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] +'</span>'));
                    });
                }
            }
        });
    });
    $("#formDados").submit(function (e) {
        e.preventDefault();
        $("span.error").remove();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = '{{ route("payment.resume", $transaction->token) }}';
            },
            error: function (err) {
                if (err.status == 422) { 
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] +'</span>'));
                    });
                }
            }
        });
    });

    $('#formStore').submit(function(e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                console.log(data);
                $.ajax({
                    type: 'GET',
                    url: '{{route("payment.UserTransaction", $transaction->id)}}',
                    data: {},
                    success: function(data) {
                        console.log("Segunda requisição executada com sucesso.");
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.error) {
                            errorContainer.html(response.error);
                            
                        } else {
                            errorContainer.html('Ocorreu um erro desconhecido na segunda requisição.');
                        }
                    }
                });
            },
            error: function(xhr, status, error) {
                var response = JSON.parse(xhr.responseText);
                if (response.error) {
                    errorContainer.html(response.error);
                } else {
                    errorContainer.html('Ocorreu um erro desconhecido.');

                }
            }
        });
    });

    $("body").on('click', '.login', function(e) {
        e.preventDefault();
        $('#modal-login').modal('show');
    });
</script>
@endsection