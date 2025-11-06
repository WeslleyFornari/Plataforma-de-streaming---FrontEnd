@extends('layouts.app')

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
    

        <div class="col-12 mt-3">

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
        </div>
        <div class="col-12 mt-3">

          <label for="password" class="input-title">Senha</label>

          <div class="clear-input-container">
            <input
              class="position-absolute clear-input form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password"
              type="password"
              id="password"
              placeholder="Digite sua nova senha"
              required
            />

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
            <input
              class="position-absolute clear-input form-control" name="password_confirmation" required autocomplete="new-password"
              type="password"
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