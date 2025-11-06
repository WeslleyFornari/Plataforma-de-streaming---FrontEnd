@extends('layouts.app')
@section('styles')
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
@endsection
@section('content')

<div class="login-background">

  <div class="card-login">
    <div class="auth-container">
      <div class="d-flex flex-column align-items-center justify-content-center">
        <p class="m-0 my-2 text-center input-title">Alterar Senha</p>
      </div>

      <form class="row align-items-center justify-content-center login-form" method="POST" action="{{ route('password.update') }}">
      @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{acharEmail($token)}}">

        <!-- <div class="col-12 mt-3">

          <label for="password" class="input-title">Email</label>

          <div class="clear-input-container">
            <input
              class="position-absolute clear-input form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus
              type="email"
              id="email"
              placeholder="Digite sua nova senha"
              required
            />

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>
        </div> -->
        <div class="col-12 mt-3">

          <span class="invalid-feedback" styele="display:none" role="alert" id="senha_nao">
              <strong>A senha não atende aos critérios necessários.</strong>
          </span>
          <label for="password" class="input-title">Senha</label>
          <div class="clear-input-container">
            <input id="password" placeholder="Digite sua nova senha" type="password" class="clear-input  form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
            <i class="icon-eye-off position-absolute custom-eye" id="toggle_password"></i>

            <div id="passwordHelp" class="tooltip-validation">
              <ul>
                <li id="minLength" class="invalid">Mínimo de 8 caracteres</li>
                <li id="uppercase" class="invalid">Pelo menos 1 letra maiúscula</li>
                <li id="specialChar" class="invalid">Pelo menos 1 caractere especial</li>
              </ul>
            </div>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>
        </div>

        <div class="col-12 mt-3">
          <label for="confirmPassword" class="input-title">Confirmar Senha</label>

          <div class="clear-input-container">
            <input id="password_confirmation" placeholder="Confirme sua nova senha" type="password" class="clear-input form-control" name="password_confirmation" required autocomplete="new-password">
            <i class="icon-eye-off position-absolute custom-eye" id="toggle_password_confirm"></i>
            <div id="confirmPasswordHelp" class="tooltip-validation">
              <span id="passwordMatch" class="invalid">As senhas não coincidem</span>
            </div>
          </div>

          <div class="col-12 mt-4">
            <button id="submitButton"
              class="grey-btn"
              type="submit">
              Salvar
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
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

document.addEventListener('DOMContentLoaded', function () {
  const passwordInput = document.getElementById('password');
  const senha_nao = document.getElementById('senha_nao');
  const submitButton = document.getElementById("submitButton");
  const confirmPasswordInput = document.getElementById('password_confirmation');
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
      submitButton.type = "button";
    }

    if (uppercaseRegex.test(value)) {
      uppercase.classList.remove('invalid');
      uppercase.classList.add('valid');
    } else {
      uppercase.classList.remove('valid');
      uppercase.classList.add('invalid');
      submitButton.type = "button";
    }

    if (specialCharRegex.test(value)) {
      specialChar.classList.remove('invalid');
      specialChar.classList.add('valid');
    } else {
      specialChar.classList.remove('valid');
      specialChar.classList.add('invalid');
      submitButton.type = "button";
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
      if(minLength.classList.contains('valid') && uppercase.classList.contains('valid') && specialChar.classList.contains('valid')){
        submitButton.type = "submit";
      }
    } else {
      passwordMatch.textContent = 'As senhas não coincidem';
      passwordMatch.classList.remove('valid');
      passwordMatch.classList.add('invalid');
      submitButton.type = "button";
    }
  }
  $('body').on('click', '#toggle_password', function(event) {
    toggleVisibility(passwordInput, this);
  });

  $('body').on('click', '#toggle_password_confirm', function(event) {
    toggleVisibility(confirmPasswordInput, this);
  });
  $('body').on('click', '#submitButton', function(event) {
    if (minLength.classList.contains('valid') && uppercase.classList.contains('valid') && specialChar.classList.contains('valid')) {
      if (passwordInput.value !== confirmPasswordInput.value) {
        senha_nao.style.display = 'block';
        senha_nao.textContent = 'As senhas não coincidem';
      } 
    } else {
      senha_nao.style.display = 'block';
      senha_nao.textContent = 'As senhas não atendem aos requisitos';
    }
  });

});


</script>
@endsection