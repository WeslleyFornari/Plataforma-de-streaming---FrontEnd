@extends('layouts.app')

@section('content')

<div class="login-background">

  <div class="card-login">
    <div class="auth-container">

    <div class="postion-relative z-2 d-flex flex-column align-items-center justify-content-center">

      <p class='m-0 my-2 text-center input-title'>Acessar</p>

      <div class='d-flex flex-row align-items-center justify-content-center mt-1 mb-3'>
        <div class='p-2 login-with-container mx-3'>
          <img
            src="{{asset('assets/img/google.svg')}}"
            alt="google"
            class="signIn-with" />
        </div>

        <div class='p-2 login-with-container mx-3'>
          <img
            src="{{asset('assets/img/apple.svg')}}"
            alt="apple"
            class="signIn-with" />
        </div>

        <a href="{{ route('login.google') }}" class="btn btn-danger btn-block">
            Login com Google
        </a>

      </div>
    </div>

    <form
      class="position-relative z-2 row align-items-center justify-content-center login-form"
      method="POST"
      action="{{ route('login') }}"
    >
    @csrf

      <div class="col-12 mt-3">

        <label for="signIn_email" class="input-title cursor-pointer">Email</label>

        <div class="clear-input-container">
          <input
            class="clear-input"
            type="text"
            name="email"
            id="signIn_email"
            value=""
            required
          />
        </div>
      </div>

      <div class="col-12 mt-3">

        <label for="signIn_password" class="input-title cursor-pointer">Senha</label>

        <div class="clear-input-container position-relative">
          <input
            class="clear-input"
            type="password"
            name="password"
            id="signIn_password"
            value=""
            required
          />
          <i class="icon-eye-off position-absolute custom-eye" id="toggle_password"></i>
        </div>
      </div>

      <div class='col-12 mt-4'>
        <button
          class="red-btn"
          type="submit">
          Entrar
        </button>
      </div>

      <div class='col-12 mt-2 text-center'>
        <a class='auth-link'>
          <span>Esqueceu sua senha?</span>
        </a>
      </div>

      <div class='col-12 mt-3'>
        <button
          class="grey-btn">
          Cadastrar
        </button>
      </div>
      </form>
    </div>
</div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.getElementById('toggle_password');
    const passwordInput = document.getElementById('signIn_password');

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
  });
</script>