<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>
                <li class="{{ Route::currentRouteName() == 'dashboard' ? 'mm-active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="waves-effect {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
<li class="menu-title">Melting</li>
                <li class="{{ Route::currentRouteName() == 'melting.charging' ? 'mm-active' : '' }}">
                    <a href="{{ route('melting.charging') }}" class="waves-effect {{ Route::currentRouteName() == 'melting.charging' ? 'active' : '' }}">
                        <i class="ri-fire-line"></i> 
                        <span>Melting Charging</span>
                    </a>
                </li>
                <li class="{{ Route::currentRouteName() == 'daily.report' ? 'mm-active' : '' }}">
                    <a href="{{ route('daily.report') }}" class="waves-effect {{ Route::currentRouteName() == 'daily.report' ? 'active' : '' }}">
                        <i class="ri-file-chart-line"></i> 
                        <span>Daily Report</span>
                    </a>
                </li>
                
            </ul>

        </div>
    </div>
</div>