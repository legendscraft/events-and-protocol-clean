<nav id="sidebarMenu" class="sidebar d-lg-block bg-info text-white collapse side-nav-custom" data-simplebar>
  <div class="sidebar-inner px-2 pt-3">
    <ul class="nav flex-column pt-3 pt-md-0">
      <li class="nav-item text-center mb-2">
          <a href="#">
            <img class="rounded text-center" alt="Image placeholder" width="250" src="/assets/img/illustrations/University-Logo-New-Vertical-White.png">
          </a>
          <h6>{{env('APP_NAME')}}</h6>
      </li>

      {{-- Guest Home --}}
      <li class="nav-item {{ request()->is('guest/home*') ? 'active' : '' }}">
        <a href="/guest/home" class="nav-link">
          <span class="sidebar-icon">
            <span class="sidebar-icon">
              <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                </path>
              </svg>
            </span>
            <span class="sidebar-text">Home</span>
          </span>
        </a>
      </li>
      {{-- End Guest List --}}

      {{-- Guest Events --}}
      <li class="nav-item {{ request()->is('guest/events*') ? 'active' : '' }}">
        <a href="/guest/events" class="nav-link">
          <span class="sidebar-icon">
            <span class="sidebar-icon"><i class="fa fa-calendar me-2"></i></span>
          </span>
          <span class="sidebar-text">Events</span>
        </a>
      </li>
      {{-- End Guest List --}}

      {{-- Guest Events --}}
      <li class="nav-item {{ request()->is('guest/view-calendar') ? 'active' : '' }}">
        <a href="/guest/view-calendar" class="nav-link">
          <span class="sidebar-icon">
            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
              <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
            </svg>
          </span>
          <span class="sidebar-text">View Calendar</span>
        </a>
      </li>
      {{-- End Guest List --}}

      {{-- Guest Payments --}}
      <li class="nav-item {{ request()->is('guest/receipts') ? 'active' : '' }}">
        <a href="/guest/receipts" class="nav-link">
          <span class="sidebar-icon">
            <span class="sidebar-icon"><i class="fa fa-clipboard me-2"></i></span>
          </span>
          <span class="sidebar-text">Search Receipt</span>
        </a>
      </li>
      {{-- End Payments List --}}

      {{-- Login --}}
      <li class="nav-item">
        <a href="/login" class="nav-link">
          <span class="sidebar-icon">
            <span class="sidebar-icon"><i class="fa fa-lock-open me-2"></i></span>
          </span>
          <span class="sidebar-text">Login</span>
        </a>
      </li>
      {{-- Login --}}
    </ul>
  </div>
</nav>





