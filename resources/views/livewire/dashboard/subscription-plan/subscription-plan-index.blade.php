<div>
    @section('title', $primaryKeyPlural ?? "Admin Dashboard")
    <main>
        <div class="container-fluid mt-3">
            <div class="row m-1 ms-0">
                <div class="col-12 ps-0">
                    <h4 class="main-title">@yield('title')</h4>
                    <ul class="app-line-breadcrumbs mb-2">
                        <li class="">
                            <a class="f-s-14 f-w-500" href="{{ route('admin.dashboard') }}">
                                <span>
                                    Dashboard
                                </span>
                            </a>
                        </li>
                        <li class="active">
                            <a class="f-s-14 f-w-500">@yield('title')</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div>
                <livewire:dashboard.subscription-plan.subscription-plan-data-table />
            </div>
        </div>
    </main>
</div>
