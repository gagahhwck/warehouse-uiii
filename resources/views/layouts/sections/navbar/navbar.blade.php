@php
    $containerNav = $containerNav ?? 'container-fluid';
@endphp

<!-- Navbar -->
<nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="{{ $containerNav }}">

        <!--  Brand demo (display only for navbar-full and hide on below xl) -->
        @if (isset($navbarFull))
            <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
                <a href="{{ url('/') }}" class="app-brand-link gap-2">
                    <img src="{{ asset('assets/img/logo/logo-uiii.png') }}" alt="" class="app-brand-img w-px-200">
                    <img src="{{ asset('assets/img/logo/72x72.png') }}" alt=""
                        class="app-brand-img-collapsed w-px-30">
                </a>

                @if (isset($menuHorizontal))
                    <!-- Display menu close icon only for horizontal-menu with navbar-full -->
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
                        <i class="bx bx-x bx-sm align-middle"></i>
                    </a>
                @endif
            </div>
        @endif

        <!-- ! Not required for layout-without-menu -->
        @if (!isset($navbarHideToggle))
            <div
                class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ? ' d-xl-none ' : '' }}">
                <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                    <i class="bx bx-menu bx-sm"></i>
                </a>
            </div>
        @endif

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Language -->
                {{-- <li class="nav-item dropdown me-2 me-xl-0">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                      <img height="30px" class="fs-3 me-1" src="{{ asset('image/flag/'. (session('locale') ?? 'en') .'.png') }}" alt="">
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                      <li>
                          <a class="dropdown-item" href="{{ url('lang/en') }}" data-language="en">
                              <img height="30px" class="fs-3 me-1" src="{{ asset('image/flag/en.png') }}" alt="">
                              <span class="align-middle">English</span>
                          </a>
                      </li>
                      <li>
                          <a class="dropdown-item" href="{{ url('lang/id') }}" data-language="id">
                              <img height="30px" class="fs-3 me-1" src="{{ asset('image/flag/id.png') }}" alt="">
                              <span class="align-middle">Indonesian</span>
                          </a>
                      </li>
                  </ul>
                </li> --}}
                <!--/ Language -->
                <!-- Notification -->
                <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="bx bx-bell bx-sm"></i>
                        <span class="badge bg-danger rounded-pill badge-notifications notification-count hide">0</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end py-0">
                        <li class="dropdown-menu-header border-bottom">
                            <div class="dropdown-header d-flex align-items-center py-3">
                                <h5 class="text-body mb-0 me-auto">Notification</h5>
                                <a href="{{ url()->current() }}" class="dropdown-notifications-all text-body mark-as-read" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark all as read">
                                    <i class="bx fs-4 bx-envelope-open"></i>
                                </a>
                            </div>
                        </li>
                        <li class="dropdown-notifications-list scrollable-container">
                            <ul id="list-notification" class="list-group list-group-flush">
                            </ul>
                        </li>
                    </ul>
                </li>
                <!--/ Notification -->
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                        data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="{{ session('user')->avatar ? minio_url(session('user')->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" alt
                                class="rounded-circle">
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item"
                                href="{{ Route::has('profile.show') ? route('profile.show') : 'javascript:void(0);' }}">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{ session('user')->avatar ? minio_url(session('user')->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}"
                                                alt class="rounded-circle">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">
                                            {{ session('user')->name }}
                                        </span>
                                        <small class="text-muted">
                                          {{ session('user')->mapping_employee_user->employee->position_history->position->detail_name ?? '-' }}
                                        </small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        @if (session('token'))
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class='bx bx-power-off me-2'></i>
                                    <span class="align-middle">Logout</span>
                                </a>
                            </li>
                            <form method="POST" id="logout-form" action="{{ route('logout') }}">
                                @csrf
                            </form>
                        @else
                            <li>
                                <a class="dropdown-item"
                                    href="{{ Route::has('login') ? route('login') : 'javascript:void(0)' }}">
                                    <i class='bx bx-log-in me-2'></i>
                                    <span class="align-middle">Login</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                <!--/ User -->
            </ul>
        </div>

    </div>
</nav>
<!-- / Navbar -->
