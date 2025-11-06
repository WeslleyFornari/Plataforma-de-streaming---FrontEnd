@extends('layouts.app')

@section('content')

<div class="login-background">

  <div class="card-login">
    <div class="auth-container">

      <div class="d-flex flex-column align-items-center justify-content-center">
        <p class="m-0 my-2 text-center input-title">Recuperação de Senha</p>
      </div>

      <form class="row align-items-center justify-content-center login-form">

        <div class="col-12 mt-3">

          <label for="forgotEmail" class="input-title">Email</label>

          <div class="clear-input-container">
            <input
              class="clear-input"
              type="email"
              name="email"
              id="forgotEmail"
              placeholder="Digite o Email que deseja recuperar o acesso."
              value=""
              required
            />
          </div>
        </div>

        <div class="col-12 mt-4">
          <button
            class="red-btn"
            type="submit"
          >
            Enviar Código
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection