<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="{{ route('dashboard.home') }}" class="logo logo-dark" aria-label="Dashboard home">
                        <span class="logo-sm">
                            <img src="{{asset('g1g-logo.svg')}}" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="{{asset('g1g-logo.svg')}}" alt="" height="17">
                        </span>
                    </a>

                    <a href="{{ route('dashboard.home') }}" class="logo logo-light" aria-label="Dashboard home">
                        <span class="logo-sm">
                            <img src="{{asset('g1g-logo.svg')}}" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="{{asset('g1g-logo.svg')}}" alt="" height="17">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

            </div>

            <div class="d-flex align-items-center">

                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" data-toggle="fullscreen">
                        <i class='bx bx-fullscreen fs-22'></i>
                    </button>
                </div>

                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                        <i class='bx bx-moon fs-22'></i>
                    </button>
                </div>

                @if (config('webpush.public_key'))
                    {{-- Shown by assets/js/dashboard-alerts.js once it confirms browser support
                         and data-can-alert; rendered for everyone so it can switch off a
                         previous user's alerts on a shared browser. --}}
                    <div class="dropdown ms-1 header-item" id="dashboard-alerts" hidden
                         data-can-alert="{{ auth()->user()->canAny(['manage-queries', 'manage-orders']) ? '1' : '0' }}"
                         data-vapid-key="{{ config('webpush.public_key') }}"
                         data-subscribe-url="{{ route('dashboard.push.subscribe') }}"
                         data-unsubscribe-url="{{ route('dashboard.push.unsubscribe') }}"
                         data-test-url="{{ route('dashboard.push.test') }}"
                         data-user="{{ auth()->id() }}"
                         data-session="{{ substr(hash('sha256', session()->getId()), 0, 16) }}">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" data-alerts-toggle
                                data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false" aria-label="Turn on alerts">
                            <i class="ri-notification-3-line fs-22" data-alerts-icon></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;">
                            <h6 class="mb-1" data-alerts-status>Alerts are off in this browser</h6>
                            <p class="text-muted small mb-3" data-alerts-help role="status" aria-live="polite"></p>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-primary btn-sm" data-alerts-enable>Turn on alerts</button>
                                <button type="button" class="btn btn-soft-primary btn-sm" data-alerts-test hidden>Send test alert</button>
                                <button type="button" class="btn btn-soft-danger btn-sm" data-alerts-disable hidden>Turn off in this browser</button>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <img class="rounded-circle header-profile-user" src="{{asset('assets/images/users/avatar-1.jpg')}}" alt="Header Avatar">
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{auth()->user()->name}}</span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <h6 class="dropdown-header">Welcome {{auth()->user()->name}}!</h6>
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
