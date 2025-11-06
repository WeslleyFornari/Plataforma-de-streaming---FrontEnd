@extends('layouts.my-account')

<style>
  
  .tooltip-validation {
    display: none;
    color: green;
    background: white;
    z-index: 10;
    border-radius: 5px;
    width: 100%;
    padding: 5px;
    font-size: 14px
  }


  tooltip-validation ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .tooltip-validation ul li {
    margin-bottom: 5px;
    font-size: 14px;
  }

  .tooltip-validation ul li.invalid {
    color: #d9534f;
    /* Vermelho para inválido */

  }

  .tooltip-validation ul li.valid {
    color: #5cb85c;
    /* Verde para válido */
  }
</style>

@section('content')

<div class="container-my-account">
  <div class="container">

    <section class='p-4 d-none d-lg-block'>
      <ul class="nav nav-tabs">
        <li class="row align-items-center justify-content-start nav-item">

          <div class='col-auto'>
            <a
              class='nav-link'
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
              class='nav-link active'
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
        href="/pages/my_account/profile">
        Alterar Senha
      </a>
    </section>

    <section class='p-4 form-container xl-size'>
      <form action="{{route('account.updatePassword')}}" id="formPassword" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row justify-content-end">

          <div class='col-sm-12 col-md-4 col-lg-4 col-xl-4 mb-3'>

            <label for='actualPassword' class='w-100 input-title'>Senha Atual</label>

            <div class="clear-input-container">
              <input
                class="clear-input"
                type='password'
                name='actual_password'
                id='actualPassword'
                value=''
                required />
              <i class="icon-eye-off position-absolute custom-eye" id="actual_password"></i>
            </div>
          </div>

          <div class='col-sm-12 col-md-4 col-lg-4 col-xl-4 mb-3'>

            <label for='newPassword' class='w-100 input-title'>Nova Senha</label>

            <div class="clear-input-container">
              <input
                class="clear-input"
                type='password'
                name='new_password'
                id='newPassword'
                value=''
                required />
              <i class="icon-eye-off position-absolute custom-eye" id="new_password"></i>
            </div>

            <div id="passwordHelp" class="tooltip-validation mt-1">
              <ul>
                <li id="minLength" class="invalid">Mínimo de 8 caracteres</li>
                <li id="uppercase" class="invalid">Pelo menos 1 letra maiúscula</li>
                <li id="specialChar" class="invalid">Pelo menos 1 caractere especial</li>
              </ul>
            </div>
          </div>

          <div class='col-sm-12 col-md-4 col-lg-4 col-xl-4 mb-3'>

            <label for='confirmNewPassword' class='w-100 input-title'>Confirmar Senha</label>

            <div class="clear-input-container">
              <input
                class="clear-input"
                type='password'
                name='confirm_new_password'
                id='confirmNewPassword'
                value=''
                required />
              <i class="icon-eye-off position-absolute custom-eye" id="new_confirm_password"></i>
              <div id="confirmPasswordHelp" class="tooltip-validation mt-1">
                <span id="passwordMatch" class="invalid">As senhas não coincidem</span>
              </div>
            </div>
          </div>
          <div class='col-sm-6 col-md-4 col-lg-4 col-xl-4 mt-5'>
            <button
              class='font-style text-white p-2 green-btn'
              type="submit">
              Salvar
            </button>
          </div>

        </div>

      </form>
    </section>
  </div>
</div>

@endsection

@section('scripts')
<script>
  $("#formPassword").submit(function(e) {

    e.preventDefault();
    $("span.error").remove();

    $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      success: function(data) {
        swal({
          title: "Parabéns",
          text: "Senha alterada com sucesso!.",
          icon: "success",
        }).then(function() {
          location.reload();
        });
        $(".disabled").remove();
      },

      error: function(err) {
        console.log(err);

        if (err.status == 422) {
          console.log(err.responseJSON);

          $('.error').remove();

          $.each(err.responseJSON.errors, function(field, messages) {
            var el = $(document).find('[name="' + field + '"]');
            var container = el.closest('.clear-input-container');

            if (container.length) {

              container.after('<span class="error" style="color: red; font-size: 14px; font-weight: bold; display: block;">' + messages[0] + '</span>');
            } else {

              el.after('<span class="error" style="color: red; font-size: 14px; font-weight: bold; display: block;">' + messages[0] + '</span>');
            }
          });
        }
      }

    });
  });

  document.addEventListener('DOMContentLoaded', function() {
    const actualPasswordEye = document.getElementById('actual_password');
    const newPasswordEye = document.getElementById('new_password');
    const confirmNewPasswordEye = document.getElementById('new_confirm_password');
    const newPassword = document.getElementById('newPassword');
    const confirmNewPassword = document.getElementById('confirmNewPassword');

    function toggleVisibility(input, toggleIcon) {
      const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
      input.setAttribute('type', type);

      if (toggleIcon.classList.contains('icon-eye-off')) {
        toggleIcon.classList.remove('icon-eye-off');
        toggleIcon.classList.add('icon-eye');
      } else {
        toggleIcon.classList.remove('icon-eye');
        toggleIcon.classList.add('icon-eye-off');
      }
    }

    actualPasswordEye.addEventListener('click', function() {
      const actualPasswordInput = document.getElementById('actualPassword');
      toggleVisibility(actualPasswordInput, this);
    });

    newPasswordEye.addEventListener('click', function() {
      const newPasswordInput = document.getElementById('newPassword');
      toggleVisibility(newPasswordInput, this);
    });

    confirmNewPasswordEye.addEventListener('click', function() {
      const confirmNewPasswordInput = document.getElementById('confirmNewPassword');
      toggleVisibility(confirmNewPasswordInput, this);
    });

    const passwordHelp = document.getElementById('passwordHelp');

    const minLength = document.getElementById('minLength');
    const uppercase = document.getElementById('uppercase');
    const specialChar = document.getElementById('specialChar');

    const uppercaseRegex = /[A-Z]/;
    const specialCharRegex = /[!@#$%^&*(),.?":{}|<>]/;

    newPassword.addEventListener('focus', function() {
      passwordHelp.style.display = 'block';
    });

    newPassword.addEventListener('blur', function() {
      passwordHelp.style.display = 'none';

    });

    newPassword.addEventListener('input', function() {
      console.log(newPassword.value + 'xpto')
      const value = newPassword.value;

      if (value.length >= 8) {
        minLength.classList.remove('invalid');
        minLength.classList.add('valid');
      } else {
        minLength.classList.remove('valid');
        minLength.classList.add('invalid');
      }

      if (uppercaseRegex.test(value)) {
        uppercase.classList.remove('invalid');
        uppercase.classList.add('valid');
      } else {
        uppercase.classList.remove('valid');
        uppercase.classList.add('invalid');
      }

      if (specialCharRegex.test(value)) {
        specialChar.classList.remove('invalid');
        specialChar.classList.add('valid');
      } else {
        specialChar.classList.remove('valid');
        specialChar.classList.add('invalid');
      }

      validatePasswordsMatch();
    });

    const confirmPasswordHelp = document.getElementById('confirmPasswordHelp');
    const passwordMatch = document.getElementById('passwordMatch');

    confirmNewPassword.addEventListener('focus', function() {
      confirmPasswordHelp.style.display = 'block';
    });

    confirmNewPassword.addEventListener('blur', function() {
      confirmPasswordHelp.style.display = 'none';
    });

    confirmNewPassword.addEventListener('input', function() {
      validatePasswordsMatch();
    });

    function validatePasswordsMatch() {
      const password = newPassword.value;
      const confirmPassword = confirmNewPassword.value;

      if (password === confirmPassword && confirmPassword !== '') {
        passwordMatch.textContent = 'As senhas coincidem';
        passwordMatch.classList.remove('invalid');
        passwordMatch.classList.add('valid');
      } else {
        passwordMatch.textContent = 'As senhas não coincidem';
        passwordMatch.classList.remove('valid');
        passwordMatch.classList.add('invalid');
      }
    }
  });
</script>
@endsection