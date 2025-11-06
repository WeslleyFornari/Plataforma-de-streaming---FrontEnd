@extends('layouts.app')

@section('content')

<div class="login-background">

  <div class="card-login">
    <div class="auth-container">

      <div class="d-flex flex-column align-items-center justify-content-center">
        <p class="m-0 my-2 text-center input-title">Alterar Senha</p>
      </div>

      <form class="row align-items-center justify-content-center login-form">

        <div class="col-12 mt-3">

          <label for="password" class="input-title">Senha</label>

          <div class="clear-input-container">
            <input
              class="position-absolute clear-input"
              type="password"
              name="password"
              id="password"
              placeholder="Digite sua nova senha"
              required
            />
          </div>
        </div>

        <div class="col-12 mt-3">

          <label for="confirmPassword" class="input-title">Confirmar Senha</label>

          <div class="clear-input-container">
            <input
              class="position-absolute clear-input"
              type="password"
              name="confirm_password"
              id="confirmPassword"
              placeholder="Confirme sua nova senha"
              required
            />
          </div>

          <div class="col-12 mt-4">
            <button
              class="grey-btn"
              type="submit"
            >
              Salvar
            </button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection