@extends('layouts.app')

@section('content')
<div class="login-background">

  <div class="card-login">
    <div class="auth-container">

      <div class="postion-relative z-2 d-flex flex-column align-items-center justify-content-center">

        <p class='m-0 my-2 text-center input-title'>Acessar</p>

        <div class='d-flex flex-row align-items-center justify-content-center mt-1 mb-3'>

          <a href="{{ route('login.google') }}">
            <div class='p-2 login-with-container mx-3'>
              <img
                src="{{asset('assets/img/google.svg')}}"
                alt="google"
                class="signIn-with" />
            </div>
          </a>

        </div>
      </div>

      <form
        class="position-relative z-2 row align-items-center justify-content-center login-form"
        method="POST"
        action="{{ route('login') }}">
        @csrf

        <div class="col-12 mt-3">

          <label for="signIn_email" class="input-title cursor-pointer">Email</label>

          <div class="clear-input-container">
            <input
              class="clear-input form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
              type="email"
              id="signIn_email"
              value="" />

            @error('email')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
        </div>

        <div class="col-12 mt-4">

          <label for="signIn_password" class="input-title cursor-pointer">Senha</label>

          <div class="clear-input-container position-relative">
            <input
              class="clear-input form-control @error('password') is-invalid @enderror"
              name="password"
              required
              autocomplete="current-password"
              type="password"
              id="signIn_password"
              value="" />
            <i class="icon-eye-off position-absolute custom-eye" id="toggle_password"></i>

            @error('password')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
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
          @if (Route::has('password.request'))
          <a class='auth-link' href="{{ route('password.request') }}">
            <span>Esqueceu sua senha?</span>
          </a>
          @endif
        </div>

      </form>
      <div class='col-12 mt-3'>
        <a class="align-content-center grey-btn text-center" id="cadastrar" href="{{route('register')}}">
          Cadastrar
        </a>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('toggle_password');
    const passwordInput = document.getElementById('signIn_password');

    togglePassword.addEventListener('click', function() {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);

      this.classList.toggle('icon-eye-off');
      this.classList.toggle('icon-eye');
    });

  });
</script>
@endsection