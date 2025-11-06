@extends('layouts.app')

@stack('styles')
<style>
  .tooltip-validation {
  position: absolute;
  top: 100%;
  left: 0;
  z-index: 10;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 5px;
  padding: 10px;
  margin-top: 5px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
  font-size: 14px;
  display: none;
  color: #333;
}

.tooltip-validation ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.tooltip-validation ul li {
  margin-bottom: 5px;
}

.tooltip-validation ul li.invalid {
  color: #d9534f; /* Vermelho para inválido */
}

.tooltip-validation ul li.valid {
  color: #5cb85c; /* Verde para válido */
}
</style>
@yield('styles')
@section('content')
<div class="login-background">

  <div class="card-login">
    <div class="auth-container">

      <div class="postion-relative z-2 d-flex flex-column align-items-center justify-content-center">

        <div class="d-flex flex-column align-items-center justify-content-center">
          <p class='m-0 my-2 text-center input-title'>Cadastrar</p>
        </div>

        <form
          class="row align-items-center justify-content-center"
          method="POST"
          action="{{ route('register') }}">
          @csrf

          <div class="col-12 my-1">

            <label for='singUp_user_name' class="input-title cursor-pointer">Nome</label>

            <div class="clear-input-container">
              <input
                id="name"
                type="text"
                class="clear-input @error('name') is-invalid @enderror"
                name="name"
                value="{{ old('name') }}"
                required autocomplete="name"
                autofocus>

              @error('name')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
          </div>

          <div class="col-12 mt-3">

            <label for='singUp_email' class="input-title cursor-pointer">Email</label>

            <div class="clear-input-container">
              <input
                id="email"
                type="email"
                class="clear-input @error('email') is-invalid @enderror"
                name="email"
                value="{{ old('email') }}"
                required autocomplete="email">

              @error('email')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
          </div>

          <div class="col-12 col-md-6 mt-3">

            <label for='singUp_password' class="input-title cursor-pointer">Senha</label>

            <div class="clear-input-container">
              <input
                id="singUp_password"
                type="password"
                class="position-absolute form clear-input form-control @error('password') is-invalid @enderror"
                name="password"
                required autocomplete="new-password">
              <i class="icon-eye-off position-absolute custom-eye" id="toggle_password"></i>

              <div id="passwordHelp" class="tooltip-validation">
                <ul>
                  <li id="minLength" class="invalid">Mínimo de 8 caracteres</li>
                  <li id="uppercase" class="invalid">Pelo menos 1 letra maiúscula</li>
                  <li id="specialChar" class="invalid">Pelo menos 1 caractere especial</li>
                </ul>
              </div>
            </div>

              @error('password')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>

          <div class="col-12 col-md-6 mt-3">

            <label for='singUp_confirm_password' class="input-title cursor-pointer">Confirmar Senha</label>

            <div class="clear-input-container">
              <input
                id="singUp_confirm_password"
                type="password"
                class="position-absolute clear-input"
                name="password_confirmation"
                required autocomplete="new-password">
              <i class="icon-eye-off position-absolute custom-eye" id="toggle_confirm_password"></i>
              <div id="confirmPasswordHelp" class="tooltip-validation">
                <span id="passwordMatch" class="invalid">As senhas não coincidem</span>
              </div>
            </div>
          </div>

          <div class='col-auto align-self-end'>
            <input
              required
              type='checkbox'
              name='conditions'
              id='conditions'
              class='input-title m-0' />
          </div>

          <div class='col-auto mt-3 px-0'>
            <label class='input-title m-0 d-flex' for='conditions'>
              Li e aceito os 
              <a href="#" data-target="modal_privacy" class="conditions ps-1" style="color: red">
                  Termos de Uso
              </a>
            </label>
          </div>

          <div class="row mt-3">
            <button
              type="submit"
              class="red-btn">
              Cadastrar
            </button>
          </div>
        </form>

        <div class='col-12 mt-2 text-center'>
          <a
            href="{{ route('login') }}"
            class='auth-link'>
            Já tem uma conta? <span>Entrar</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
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

  const passwordHelp = document.getElementById('passwordHelp');

  const minLength = document.getElementById('minLength');
  const uppercase = document.getElementById('uppercase');
  const specialChar = document.getElementById('specialChar');

  const uppercaseRegex = /[A-Z]/;
  const specialCharRegex = /[!@#$%^&*(),.?":{}|<>]/;

  passwordInput.addEventListener('focus', function () {
    passwordHelp.style.display = 'block';
  });

  passwordInput.addEventListener('blur', function () {
    passwordHelp.style.display = 'none';
  });

  passwordInput.addEventListener('input', function () {
    const value = passwordInput.value;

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

  confirmPasswordInput.addEventListener('focus', function () {
    confirmPasswordHelp.style.display = 'block';
  });

  confirmPasswordInput.addEventListener('blur', function () {
    confirmPasswordHelp.style.display = 'none';
  });

  confirmPasswordInput.addEventListener('input', function () {
    validatePasswordsMatch();
  });

  function validatePasswordsMatch() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;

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