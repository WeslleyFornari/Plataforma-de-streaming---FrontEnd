@extends('layouts.app')

@section('content')

<div class="login-background">

  <div class="card-login">
    <div class="auth-container">

      <div class="d-flex flex-column align-items-center justify-content-center">
        <p class="m-0 my-2 text-center input-title">Recuperação de Senha</p>
      </div>

        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

      <form class="row align-items-center justify-content-center login-form" method="POST" action="{{ route('password.email') }}">
      @csrf

        <div class="col-12 mt-3">

          <label for="forgotEmail" class="input-title">Email</label>

          <div class="clear-input-container">
            <input
              class="clear-input form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
              type="email"
              id="forgotEmail"
              placeholder="Digite o Email que deseja recuperar o acesso."
              value=""
              required
            />
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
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