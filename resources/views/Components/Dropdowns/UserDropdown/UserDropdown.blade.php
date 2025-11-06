@if (Auth::check() && Auth::user()->role == 'user')
<div
  class="dropdown"
  onmouseover="openDropdown()"
  onmouseout="closeDropdown()"
  id="userDropdown">
  <button
    class="d-flex align-items-center justify-content-center p-2 user-btn"
    id="dropdownToggle"
    onclick="toggleDropdown(event)">
    <i class="icon-user-03 me-2 custom-user"></i>
    Olá, {{FirstName(Auth::user()->name)}}
  </button>

  <div class="dropdown-menu">
    <a
      href="{{route('account.profile')}}"
      class='dropdown-option sidebar-btn'
      data-sidebar='sidebar'>
      Minha Conta
    </a>
    <form method="POST"
      action="{{ route('logout') }}">
      @csrf
      <button
        class='dropdown-option'
        type="submit">
        Logout
      </button>
    </form>
  </div>
</div>

@else
  <a href="{{ route('register') }}" class="btn btn-outline-light">Cadastre-se</a>
  <a href="{{ route('login') }}" class="btn btn-brand">Entrar</a>
@endif


<script>
  let isDropdownOpen = false;

  function openDropdown() {
    const dropdownMenu = document.querySelector('#userDropdown .dropdown-menu');
    dropdownMenu.classList.add('show');
  }

  function closeDropdown() {
    if (!isDropdownOpen) {
      const dropdownMenu = document.querySelector('#userDropdown .dropdown-menu');
      dropdownMenu.classList.remove('show');
    }
  }

  function toggleDropdown(event) {
    event.stopPropagation();
    isDropdownOpen = !isDropdownOpen;

    const dropdownMenu = document.querySelector('#userDropdown .dropdown-menu');
    if (isDropdownOpen) {
      dropdownMenu.classList.add('show');
    } else {
      dropdownMenu.classList.remove('show');
    }
  }

  document.addEventListener('click', (event) => {
    const dropdown = document.getElementById('userDropdown');
    if (!dropdown.contains(event.target)) {
      const dropdownMenu = dropdown.querySelector('.dropdown-menu');
      dropdownMenu.classList.remove('show');
      isDropdownOpen = false;
    }
  });
</script>