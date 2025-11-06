@extends('layouts.app')

@section('content')

<div class="login-background">

  <div class="card-login">
    <div class="row align-items-center justify-content-center p-4 auth-container md-size">

      <div class="postion-relative z-2 d-flex flex-column align-items-center justify-content-center">

        <div class="d-flex flex-column align-items-center justify-content-center">
          <p class='m-0 my-2 text-center input-title'>Cadastrar</p>
        </div>

        <form
          class="row align-items-center justify-content-center login-form"
        >

          <div class='col-12 my-1'>

            <label for='singUp_user_name' class="input-title cursor-pointer">Nome</label>

            <div class='clear-input-container'>
              <input
                class="clear-input"
                type='text'
                name='name'
                id='singUp_user_name'
                value=''
                required
              />
            </div>
          </div>

          <div class='col-12 mt-3'>

            <label for='singUp_email' class="input-title cursor-pointer">Email</label>,

            <div class='clear-input-container'>
              <input
                class="clear-input"
                type='text'
                name='email'
                id='singUp_email'
                value=''
                required
              />
            </div>
          </div>

          <div class='col-12 col-md-6 mt-3'>

            <label for='singUp_password' class="input-title cursor-pointer">Senha</label>

            <div class='clear-input-container'>
              <input
                class="position-absolute clear-input"
                type='password'
                name='password'
                id='singUp_password'
                value=''
                required
              />
              <i class="icon-eye-off position-absolute custom-eye" id="toggle_password"></i>
            </div>
          </div>

          <div class='col-12 col-md-6 mt-3'>

            <label for='singUp_confirm_password' class="input-title cursor-pointer">Confirmar Senha</label>

            <div class='clear-input-container'>
              <input
                class="position-absolute clear-input"
                type='password'
                name='password'
                id='singUp_confirm_password'
                value=''
                required
              />
              <i class="icon-eye-off position-absolute custom-eye" id="toggle_confirm_password"></i>
            </div>
          </div>

          <div class='col-auto align-self-end'>
            <input
              required
              type='checkbox'
              name='conditions'
              id='conditions'
              class='input-title m-0'
              required
            />
          </div>

          <div class='col-auto mt-3 px-0'>
            <label class='input-title m-0' for='conditions'>
              Li e aceito os
              <span class="conditions"> Termos de Uso </span>
            </label>
          </div>

          <div class='col-12 mt-4'>
            <button
              class="red-btn "
              type='submit'>
              Cadastrar
            </button>
          </div>

          <div class='col-12 mt-2 text-center'>
            <a
              class='auth-link'
            >
              Já tem uma conta? <span>Entrar</span>
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.getElementById('toggle_password');
    const passwordInput = document.getElementById('singUp_password');

    const toggleConfirmPassword = document.getElementById('toggle_confirm_password');
    const confirmPasswordInput = document.getElementById('singUp_confirm_password');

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

    togglePassword.addEventListener('click', function () {
      toggleVisibility(passwordInput, this);
    });

    toggleConfirmPassword.addEventListener('click', function () {
      toggleVisibility(confirmPasswordInput, this);
    });
  });
</script>


@endsection