<header class="pc-header">
    <div class="header-wrapper">

        {{-- Mobile --}}
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <li class="pc-h-item pc-sidebar-collapse">
                    <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>

                <li class="dropdown pc-h-item d-inline-flex d-md-none">
                    <a class="pc-head-link dropdown-toggle arrow-none m-0"
                       data-bs-toggle="dropdown" href="#">
                        <i class="ti ti-search"></i>
                    </a>

                    <div class="dropdown-menu pc-h-dropdown drp-search">
                        <form class="px-3">
                            <div class="form-group mb-0 d-flex align-items-center">
                                <i data-feather="search"></i>
                                <input type="search" class="form-control border-0" placeholder="Search here...">
                            </div>
                        </form>
                    </div>
                </li>

                <li class="pc-h-item d-none d-md-inline-flex">
                    <form class="header-search">
                        <i data-feather="search" class="icon-search"></i>
                        <input type="search" class="form-control" placeholder="Search here...">
                    </form>
                </li>
            </ul>
        </div>

        {{-- User Menu --}}
        <div class="ms-auto">
            <ul class="list-unstyled">

                {{-- Notification --}}
                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#">
                        <i class="ti ti-mail"></i>
                    </a>

                    {{-- Dropdown message (tetap sama seperti file mantis asli) --}}
                    <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header">
                            <h5 class="m-0">Messages</h5>
                        </div>
                        <div class="dropdown-body text-wrap">
                            <p class="text-muted small">Tidak ada pesan baru.</p>
                        </div>
                    </div>
                </li>

                {{-- User Profile --}}
                <li class="dropdown pc-h-item header-user-profile">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        href="#">
                        <img src="{{ asset('template/dist/assets/images/user/avatar-2.jpg') }}" class="user-avtar">
                        <span>{{ Auth::user()->name }}</span>
                    </a>

                    {{-- Dropdown Profile --}}
                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header">
                            <div class="d-flex mb-1">
                                <div class="flex-shrink-0">
                                    <img src="{{ asset('template/dist/assets/images/user/avatar-2.jpg') }}"
                                         alt="user-image" class="user-avtar wid-35">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                                    <span>{{ Auth::user()->email }}</span>
                                </div>

                                {{-- Logout Icon --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="pc-head-link bg-transparent border-0">
                                        <i class="ti ti-power text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <ul class="nav drp-tabs nav-fill nav-tabs" id="mydrpTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link active"
                                    id="drp-t1"
                                    data-bs-toggle="tab"
                                    data-bs-target="#drp-tab-1"
                                    type="button"
                                    role="tab"
                                    aria-selected="true">
                                    <i class="ti ti-user"></i> Profile
                                </button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link"
                                    id="drp-t2"
                                    data-bs-toggle="tab"
                                    data-bs-target="#drp-tab-2"
                                    type="button"
                                    role="tab"
                                    aria-selected="false">
                                    <i class="ti ti-settings"></i> Setting
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="mysrpTabContent">

                            {{-- TAB PROFILE --}}
                            <div class="tab-pane fade show active"
                                 id="drp-tab-1"
                                 role="tabpanel">

                                {{-- Edit Profile (mengarah ke halaman profile BREEZE) --}}
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="ti ti-edit-circle"></i>
                                    <span>Edit Profile</span>
                                </a>

                                {{-- View Profile (langsung ke halaman profile breeze juga) --}}
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="ti ti-user"></i>
                                    <span>View Profile</span>
                                </a>

                                <a href="#!" class="dropdown-item">
                                    <i class="ti ti-wallet"></i>
                                    <span>Billing</span>
                                </a>

                                {{-- Logout --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-start">
                                        <i class="ti ti-power"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>

                            </div>

                            {{-- TAB SETTINGS --}}
                            <div class="tab-pane fade"
                                 id="drp-tab-2"
                                 role="tabpanel">
                                <a href="#!" class="dropdown-item">
                                    <i class="ti ti-help"></i>
                                    <span>Support</span>
                                </a>
                                <a href="#!" class="dropdown-item">
                                    <i class="ti ti-user"></i>
                                    <span>Account Settings</span>
                                </a>
                            </div>

                        </div>

                    </div>
                </li>

            </ul>
        </div>

    </div>
</header>
