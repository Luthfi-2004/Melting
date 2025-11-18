
<div class="vertical-menu">
  <div data-simplebar class="h-100">
    <div id="sidebar-menu">
      <ul class="metismenu list-unstyled" id="side-menu">
        <li class="menu-title">Menu</li>
       {{-- Ini adalah kode BARU yang sudah diperbaiki --}}
<li class="{{ Route::currentRouteName() == 'dashboard' ? 'mm-active' : '' }}">
    <a href="{{ route('dashboard') }}" class="waves-effect {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">
        <i class="ri-dashboard-line"></i>
        <span>Dashboard</span>
    </a>
</li>
        
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</div>