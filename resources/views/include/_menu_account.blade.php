<div class="account-breadcrumb inactive">
        <div class="menu-mobile-account">
          <a href="#" class="openMyAccount">Minha Conta</a>
          <ul>
            <li>
            <a
            @if (request()->routeIs('account.profile')) class='active' @endif
              href="{{route('account.profile')}}">
              Meus Dados
            </a>
            </li>

            <li>
            <a
            @if (request()->routeIs('account.my_purchases'))
            class='active'
            @endif
              href="{{route('account.my_purchases')}}">
              Minhas Compras
            </a>
            </li>

          <li>
            <a
            @if (request()->routeIs('account.alter_password'))
            class='active'
            @endif
              href="{{route('account.alter_password')}}">
              Alterar Senha
            </a>
            </li>

          <li>
            <a
            @if (request()->routeIs('account.history'))
            class='active'
            @endif
              href="{{route('account.history')}}">
              Histórico
            </a>
            </li>


          </ul>
        </div>
      </div>