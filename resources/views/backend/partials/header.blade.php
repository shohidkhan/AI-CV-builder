<header class="header-main bg-white">
    <div class="container-fluid">
        <div class="row">
            <div class="col-6 col-sm-4 d-flex align-items-center header-left p-0">
                <span class="header-toggle me-3">
                    <i class="iconoir-view-grid"></i>
                </span>
            </div>

            <div class="col-6 col-sm-8 d-flex align-items-center justify-content-end header-right p-0">

                <ul class="d-flex align-items-center">

                    <li class="header-dark">
                        <div class="sun-logo head-icon">
                            <i class="iconoir-sun-light"></i>
                        </div>
                        <div class="moon-logo head-icon">
                            <i class="iconoir-half-moon"></i>
                        </div>
                    </li>

                    <li class="header-profile">
                        <a aria-controls="profilecanvasRight" class="d-block head-icon"
                            data-bs-target="#profilecanvasRight" data-bs-toggle="offcanvas" href="#" role="button">
                            <img alt="avtar" class="b-r-50 h-35 w-35 bg-dark"
                                src="{{ asset(auth()->user()->avatar ?? 'backend/assets/images/profile.jpeg') }}">
                        </a>

                        <div aria-labelledby="profilecanvasRight" class="offcanvas offcanvas-end header-profile-canvas"
                            id="profilecanvasRight" tabindex="-1">
                            <div class="offcanvas-body app-scroll">
                                <ul class="">
                                    <li class="d-flex gap-3 mb-3">
                                        <div class="d-flex-center">
                                            <span class="h-45 w-45 d-flex-center b-r-10 position-relative">
                                                <img alt="" class="img-fluid b-r-10"
                                                    src="{{ asset(auth()->user()->avatar ?? 'backend/assets/images/profile.jpeg') }}">
                                            </span>
                                        </div>
                                        <div class="text-start mt-2">
                                            <h6 class="mb-0"> {{ auth()->user()->name }}
                                            </h6>
                                            <p class="f-s-12 mb-0 text-secondary">{{ auth()->user()->email }}</p>
                                            </p>
                                        </div>
                                    </li>

                                    <li>
                                        <a class="f-w-500" href="profile.html" target="_blank">
                                            <i class="iconoir-user-love pe-1 f-s-20"></i> Profile
                                            Details
                                        </a>
                                    </li>
                                    <li>
                                        <a class="f-w-500" href="setting.html" target="_blank">
                                            <i class="iconoir-settings pe-1 f-s-20"></i> Settings
                                        </a>
                                    </li>
                                    <li>
                                        <a class="mb-0 btn btn-light-danger btn-sm justify-content-center "
                                            href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                            <i class="ph-duotone  ph-sign-out pe-1 f-s-20"></i> Log Out
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>