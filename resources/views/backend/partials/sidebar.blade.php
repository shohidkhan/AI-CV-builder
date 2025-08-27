<nav>
    <div class="app-logo text-center" style="border-bottom: 1px solid #e5e5e5; padding: .5rem;">
        <a class="logo d-inline-block" href="{{ route('admin.dashboard') }}">
            <img alt="Logo" style="width: 60px"
                src="{{ asset($systemSetting->logo ?? 'backend/assets/images/logo/1.png') }}">
        </a>

        <span class="bg-light-primary toggle-semi-nav">
            <i class="iconoir-arrow-right"></i>
        </span>
    </div>
    <div class="app-nav" id="app-simple-bar">
        <ul class="main-nav p-0 mt-2">

            {{-- Dashboard --}}
            <li class="menu-title">
                <span>Dashboard</span>
            </li>
            <li class="no-sub active">
                <a class="show" aria-expanded="{{ request()->routeIs('admin.dashboard') ? 'true' : false }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="iconoir-dashboard-dots"></i> Dashboard
                </a>
            </li>

            <li class="no-sub">
                <a class="" aria-expanded="{{ request()->routeIs('user.index') ? 'true' : false }}"
                    href="{{ route('user.index') }}">
                    <i class="iconoir-community"></i> Users
                </a>
            </li>

            <li class="no-sub">
                <a class="{{ request()->routeIs('resumeTemplate.index') ? 'active' : '' }}"
                aria-expanded="{{ request()->routeIs('resumeTemplate.index') ? 'true' : 'false' }}"
                href="{{ route('resumeTemplate.index') }}">

                <svg width="24px" height="24px" stroke-width="1.5" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg" color="#000000">
                        <path d="M6 3L6 21" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M18 3L18 21" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M3 6L21 6" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M3 18L21 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                Resume Templates
                </a>
            </li>
            <li class="no-sub">
                <a class="{{ request()->routeIs('job-role.index') ? 'active' : '' }}"
                aria-expanded="{{ request()->routeIs('job-role.index') ? 'true' : 'false' }}"
                href="{{ route('job-role.index') }}">

                <svg width="24px" height="24px" stroke-width="1.5" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg" color="#000000">
                        <path d="M6 3L6 21" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M18 3L18 21" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M3 6L21 6" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M3 18L21 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                Job Roles
                </a>
            </li>

            {{-- CMS --}}
            <li class="menu-title"><span>CMS</span></li>
            <li class="no-sub">
                <a class="" aria-expanded="{{ request()->routeIs('faqs.index') ? 'true' : false }}"
                    href="{{ route('faqs.index') }}">
                    <i class="iconoir-question-mark"></i> FAQs
                </a>
            </li>
            <li>
                <a aria-expanded="{{ request()->routeIs('cms.*') ? 'true' : false }}" class="" data-bs-toggle="collapse"
                    href="#cms">
                    <i class="iconoir-settings"></i> CMS
                </a>
                <ul class="collapse {{ request()->routeIs('cms.*') ? 'show' : ' ' }}" id="cms">
                    <li class="{{ request()->routeIs('cms.adminLoginSection') ? 'active' : false }}">
                        <a href="{{ route('cms.adminLoginSection') }}">Admin Login Page</a>
                    </li>
                    <li class="{{ request()->routeIs('cms.heroSection') ? 'active' : false }}">
                        <a href="{{ route('cms.heroSection') }}">Hero Section</a>
                    </li>
                </ul>
            </li>

            {{-- Settings Section --}}
            <li class="menu-title"><span>Settings</span></li>
            <li>
                <a aria-expanded="{{ request()->routeIs(['dynamicPages.*', 'setting.*','social.*']) ? 'true' : false }}" class=""
                    data-bs-toggle="collapse" href="#settings">
                    <i class="iconoir-settings"></i> Settings
                </a>
                <ul class="collapse {{ request()->routeIs(['dynamicPages.*', 'setting.*']) ? 'show' : ' ' }}"
                    id="settings">
                    <li class="{{ request()->routeIs('setting.profileSetting') ? 'active' : false }}">
                        <a href="{{ route('setting.profileSetting') }}">Profile Settings</a>
                    </li>

                    <li class="{{ request()->routeIs('setting.systemSetting') ? 'active' : false }}">
                        <a href="{{ route('setting.systemSetting') }}">System Settings</a>
                    </li>

                    <li class="{{ request()->routeIs('dynamicPages.*') ? 'active' : false }}">
                        <a href="{{ route('dynamicPages.index') }}">Dynamic Pages</a>
                    </li>

                    <li class="{{ request()->routeIs('setting.mailSetting') ? 'active' : false }}">
                        <a href="{{ route('setting.mailSetting') }}">Mail Settings</a>
                    </li>
                    <li class="{{ request()->routeIs('setting.socialMedia') ? 'active' : false }}">
                        <a href="{{ route('setting.socialMedia') }}">Social Media Settings</a>
                    </li>
                    {{-- <li>
                        <a class="{{ request()->routeIs('setting.socialMedia') ? 'active' : false }}" href="{{ route('setting.socialMedia') }}">Social Media Settings</a>
                    </li>--}}

                </ul>
            </li>

            {{-- <li>
                <a aria-expanded="false" class="" data-bs-toggle="collapse" href="#chart">
                    <i class="iconoir-settings"></i> Settings
                </a>
                <ul class="collapse" id="chart">

                    <li><a href="chart_js.html">Profile Settings</a></li>

                    <li class="another-level">
                        <a aria-expanded="false" class="" data-bs-toggle="collapse" href="#apexcharts-page">
                            Apexcharts
                        </a>
                        <ul class="collapse" id="apexcharts-page">
                            <li><a href="line.html">Line</a></li>
                            <li><a href="area.html">Area</a></li>
                            <li><a href="column.html">Column</a></li>
                            <li><a href="bar.html">Bar</a></li>
                            <li><a href="mixed.html">Mixed</a></li>
                            <li><a href="timeline_range_charts.html">Timeline & Range-Bars</a></li>
                            <li><a href="candlestick_charts.html">Candlestick</a></li>
                            <li><a href="boxplot.html">Boxplot</a></li>
                            <li><a href="bubble.html">Bubble</a></li>
                            <li><a href="scatter.html">Scatter</a></li>
                            <li><a href="heatmap.html">Heatmap</a></li>
                            <li><a href="treemap.html">Treemap</a></li>
                            <li><a href="pie.html">Pie</a></li>
                            <li><a href="radialbar.html">Radialbar</a></li>
                            <li><a href="radar.html">Radar</a></li>
                        </ul>
                    </li>
                </ul>
            </li> --}}
        </ul>
    </div>

    <div class="menu-navs">
        <span class="menu-previous"><i class="ti ti-chevron-left"></i></span>
        <span class="menu-next"><i class="ti ti-chevron-right"></i></span>
    </div>

</nav>
