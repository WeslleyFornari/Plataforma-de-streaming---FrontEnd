@extends('layouts.my-account')


@section('content')

<div class="container-my-account">
  <div class="container">

    <section class='p-4 d-none d-lg-block'>
      <ul class="nav nav-tabs">
        <li class="row align-items-center justify-content-start nav-item">

          <div class='col-auto'>
            <a
              class='nav-link active'
              href="{{route('account.profile')}}">
              Meus Dados
            </a>
          </div>

          <div class='col-auto'>
            <a
              class='nav-link'
              href="{{route('account.my_purchases')}}">
              Minhas Compras
            </a>
          </div>

          <div class='col-auto'>
            <a
              class='nav-link'
              href="{{route('account.alter_password')}}">
              Alterar Senha
            </a>
          </div>

          <div class='col-auto'>
            <a
              class='nav-link'
              href="{{route('account.history')}}">
              Histórico
            </a>
          </div>
        </li>
      </ul>
    </section>

    <section class='d-flex flex-row align-items-center justify-content-start p-4 d-block d-lg-none'>
     @include('include._menu_account')
     

      
      <i class="icon-chevron-right mx-2 account-breadcrumb-icon"></i>
      <a
        class='account-breadcrumb active'
        href="{{route('account.profile')}}">
        Meus dados
      </a>
    </section>

    <section class='p-4 form-container xl-size'>
    <form action="{{route('account.update')}}" id="formStoreAccount" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
        <div class='row align-items-center justify-content-center'>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='nome' class="input-title mt-3">Nome*</label>

            <div class='clear-input-container'>
              <input
                class='clear-input'
                type="text"
                name='name'
                id="nome"
                value='{{@$user->name}}' />
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='nascimento' class="input-title mt-3">Data de Nascimento</label>

            <div class='clear-input-container'>
              <input
                class='clear-input'
                type="date"
                name='date_of_birth'
                id="nascimento"
                value='{{@$user->details?->date_of_birth}}'
                max="{{ now()->subYears(16)->format('Y-m-d') }}" />
                
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='email' class="input-title mt-3">Email*</label>

            <div class='clear-input-container'>
              <input
                class='clear-input'
                type="text"
                name='email'
                id='email'
                value='{{@$user->email}}' />
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='uf' class="input-title mt-3">UF</label>

            <div class='clear-input-container'>
              <input
                class='clear-input'
                type="text"
                name='state'
                id='uf'
                value='{{@$user->details?->state}}' />
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='cidade' class="input-title mt-3">Cidade</label>

            <div class='clear-input-container'>
              <input
                class='clear-input'
                type="text"
                name='city'
                id='cidade'
                value='{{@$user->details?->city}}' />
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='pais' class="input-title mt-3">País</label>

            <div class='clear-input-container'>
              <input
                class='clear-input'
                type="text"
                name='country'
                id='pais'
                value='{{@$user->details?->country}}' />
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='sexo' class="input-title mt-3">Sexo</label>

            <div class="row align-items-center justify-content-center radio-height">

              <div class='col-6'>
                <div class='row align-items-center justify-content-center'>

                  <div class='col-auto'>
                    <input type="radio" id="male" name="gender" value="male" @if (@$user->details?->gender == 'male') checked @endif/>
                    <!-- <div class="custom-radio"><span></span></div> -->
                  </div>
                  <label
                    for="male"
                    class="col-auto input-title m-0">
                    Masculino
                  </label>
                </div>
              </div>

              <div class='col-6'>
                <div class='row align-items-center justify-content-center'>

                  <div class='col-auto'>
                    <input type="radio" id="female" name="gender" value="female" @if (@$user->details?->gender == 'female') checked @endif/>
                    <!-- <div class="custom-radio"><span></span></div> -->
                  </div>
                  <label
                    for="female"
                    class="col-auto input-title m-0">
                    Feminino
                  </label>
                </div>
              </div>
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='idioma' class="input-title mt-3">CPF*</label>

            <div class='clear-input-container'>
              <input type="text" id="document" name="document" class="clear-input form-control cpfMask" value="{{@$user?->document}}">
            </div>
          </div>

          <div class='col-sm-12 col-md-6 col-lg-4 col-xl-4'>

            <label for='timezone' class="input-title mt-3">Celular/Telefone*</label>

            <div class='clear-input-container'>
              <!-- <select
                class='clear-input'
                name='timezone'
                id='timezone'
                value=''>

                <option>opção</option>
                <option>opção</option>
                <option>opção</option>
                <option>opção</option>
              </select> -->
              <input type="text" name="mobile_phone" class="clear-input form-control phoneMask" value="{{@$user?->mobile_phone}}">
            </div>
          </div>
        </div>

        <div class="d-flex row align-items-center justify-content-between mt-4">

          <div class='col-sm-6 col-md-4 col-lg-4 col-xl-4 order-lg-1 order-2 mt-4 mt-sm-0 text-center'>
            <button
              class='p-2 delete-account-btn font-style'
              type="button" id="confirmDelete">
              <i class='icon-trash-01 mx-1'></i>
              Remover conta
            </button>
          </div>

          <div class='col-sm-6 col-md-4 col-lg-4 col-xl-4 order-lg-2 order-1 text-center'>
            <button
              class='font-style text-white green-btn'
              type="submit"
            >
              Salvar
            </button>
          </div>
        </div>
    </form>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" style="margin-top: calc(50% - 700px);">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmação de Senha</h5>
        <button type="button" class="btn-close exclusao" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Para prosseguir com a exclusão da sua conta, é necessário confirmar sua senha.</p>
        <form action="{{route('account.delete')}}" id="passwordConfirmationForm" method="POST" enctype="multipart/form-data">
        @csrf
          <div class="mb-3">
            <label for="passwordInput" class="form-label">Senha</label>
            <input type="password" class="form-control" name="password" placeholder="Digite sua senha" required>
          </div>
          <div class="row justify-content-between">
            <button type="button" class="btn btn-danger exclusao col-3 mx-2">Cancelar</button>
            <button type="submit" class="btn btn-success col-3 mx-2">Confirmar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


@endsection
@section('scripts')
<script>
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

  $('body').on('click', '#confirmDelete', function (e) {
      $("#confirmDeleteModal").css("opacity", 1);
      $("#confirmDeleteModal").css("display", 'block');
      $("#confirmDeleteModal").css("background-color", "rgba(0, 0, 0, 0.8)");


    });
  $('body').on('click', '.exclusao', function (e) {
      $("#confirmDeleteModal").css("opacity", 0);
      $("#confirmDeleteModal").css("display", 'none');

    });

  $("#formStoreAccount").submit(function (e) {
   
    e.preventDefault();
    $("span.error").remove();
    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (data) {
            swal({
                title: "Parabéns",
                text: "Informações atualizadas com sucesso!.",
                icon: "success",
            }).then(function() {
                location.reload();
            });
            $(".disabled").remove();
        },
        error: function (err) {
            console.log(err);

            if (err.status == 422) {
                console.log(err.responseJSON);
                $('#success_message').fadeIn().html(err.responseJSON.message);
                console.warn(err.responseJSON.errors);
                $.each(err.responseJSON.errors, function (i, error) {
                    var el = $(document).find('[name="' + i + '"]');
                    el.after($('<span class="error" style="color: red;">' + error[0] +
                        '</span>'));
                });
            }
        }
    });
});

$("#passwordConfirmationForm").submit(function (e) {
    e.preventDefault();
    $("span.error").remove();
    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (data) {
            swal({
                title: "Usuário Deletado",
                text: "Usuário deletado com sucesso!.",
                icon: "success",
            }).then(function() {
                window.location.href = '{{route("home")}}';
            });
            $(".disabled").remove();
        },
        error: function (err) {
            if (err.status === 400) {
              var errors = JSON.parse(err.responseText);
                if (errors.error == 'senha_incorreta') {
                    var el = $(document).find('[name="password"]');
                    el.after($('<span class="error" style="color: red;">A senha está incorreta.</span>'));
                }
            }
            else {
                if (err.status == 422) {
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] + '</span>'));
                    });
                }
            }
        }

    });
});
</script>
@endsection