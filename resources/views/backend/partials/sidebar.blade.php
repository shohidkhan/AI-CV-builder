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
            <li class="no-sub">
                <a class="{{ request()->routeIs('stripe.credentials') ? 'active' : '' }}"
                aria-expanded="{{ request()->routeIs('stripe.credentials') ? 'true' : 'false' }}"
                href="{{ route('stripe.credentials') }}">

                <svg
                xmlns="http://www.w3.org/2000/svg"
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="#007aff"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                >
                <path d="M11.453 8.056c0 -.623 .518 -.979 1.442 -.979c1.69 0 3.41 .343 4.605 .923l.5 -4c-.948 -.449 -2.82 -1 -5.5 -1c-1.895 0 -3.373 .087 -4.5 1c-1.172 .956 -2 2.33 -2 4c0 3.03 1.958 4.906 5 6c1.961 .69 3 .743 3 1.5c0 .735 -.851 1.5 -2 1.5c-1.423 0 -3.963 -.609 -5.5 -1.5l-.5 4c1.321 .734 3.474 1.5 6 1.5c2 0 3.957 -.468 5.084 -1.36c1.263 -.979 1.916 -2.268 1.916 -4.14c0 -3.096 -1.915 -4.547 -5 -5.637c-1.646 -.605 -2.544 -1.07 -2.544 -1.807z" />
                </svg>

                Stripe Credentials
                </a>
            </li>
            <li class="no-sub">
                <a class="{{ request()->routeIs('paypal.credentials') ? 'active' : '' }}"
                aria-expanded="{{ request()->routeIs('paypal.credentials') ? 'true' : 'false' }}"
                href="{{ route('paypal.credentials') }}">
                <svg
                xmlns="http://www.w3.org/2000/svg"
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="#007aff"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                >
                <path d="M10 13l2.5 0c2.5 0 5 -2.5 5 -5c0 -3 -1.9 -5 -5 -5h-5.5c-.5 0 -1 .5 -1 1l-2 14c0 .5 .5 1 1 1h2.8l1.2 -5c.1 -.6 .4 -1 1 -1zm7.5 -5.8c1.7 1 2.5 2.8 2.5 4.8c0 2.5 -2.5 4.5 -5 4.5h-2.6l-.6 3.6a1 1 0 0 1 -1 .8l-2.7 0a.5 .5 0 0 1 -.5 -.6l.2 -1.4" />
                </svg>
                Paypal Credentials
                </a>
            </li>
            <li class="no-sub">
                <a class="{{ request()->routeIs('openai.credentials') ? 'active' : '' }}"
                aria-expanded="{{ request()->routeIs('openai.credentials') ? 'true' : 'false' }}"
                href="{{ route('openai.credentials') }}">
                <svg
                xmlns="http://www.w3.org/2000/svg"
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="#007aff"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                >
                <path d="M8 16v-6a2 2 0 1 1 4 0v6" />
                <path d="M8 13h4" />
                <path d="M16 8v8" />
                </svg>
                Open AI Credentials
                </a>
            </li>

            <li class="no-sub">
                <a class="{{ request()->routeIs('subscription.plan') ? 'active' : '' }}"
                aria-expanded="{{ request()->routeIs('subscription.plan') ? 'true' : 'false' }}"
                href="{{ route('subscription.plan') }}">
              <svg width="28px" stroke-width="1.5" height="28px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" color="#0077e6"><path d="M19 21H5C3.89543 21 3 20.1046 3 19V5C3 3.89543 3.89543 3 5 3H19C20.1046 3 21 3.89543 21 5V19C21 20.1046 20.1046 21 19 21Z" stroke="#0077e6" stroke-width="1.5"></path><path d="M3 15H9.4C9.73137 15 10.0053 15.2783 10.1504 15.5762C10.3564 15.9991 10.8442 16.5 12 16.5C13.1558 16.5 13.6436 15.9991 13.8496 15.5762C13.9947 15.2783 14.2686 15 14.6 15H21" stroke="#0077e6" stroke-width="1.5"></path><path d="M3 7H21" stroke="#0077e6" stroke-width="1.5"></path><path d="M3 11H21" stroke="#0077e6" stroke-width="1.5"></path></svg>
                Subscription Plans
                </a>
            </li>


            <li class="no-sub">
                <a class="{{ request()->routeIs('subscribers') ? 'active' : '' }}"
                aria-expanded="{{ request()->routeIs('subscribers') ? 'true' : 'false' }}"
                href="{{ route('subscribers') }}">
                <svg
                xmlns="http://www.w3.org/2000/svg"
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="#007aff"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                >
                <path d="M8 16v-6a2 2 0 1 1 4 0v6" />
                <path d="M8 13h4" />
                <path d="M16 8v8" />
                </svg>
                Manage Subscribers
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
                <ul class="collapse {{ request()->routeIs('cms.*','create.resume','cover.letter','interview','job.match','linkedin.profile') ? 'show' : ' ' }}" id="cms">
                    <li class="{{ request()->routeIs('cms.adminLoginSection') ? 'active' : false }}">
                        <a href="{{ route('cms.adminLoginSection') }}">Admin Login Page</a>
                    </li>
                    <li class="{{ request()->routeIs('cms.heroSection') ? 'active' : false }}">
                        <a href="{{ route('cms.heroSection') }}">Hero Section</a>
                    </li>
                    <li class="{{ request()->routeIs('create.resume') ? 'active' : false }}">
                        <a href="{{ route('create.resume') }}">Resume Create</a>
                    </li>
                    <li class="{{ request()->routeIs('cover.letter') ? 'active' : false }}">
                        <a href="{{ route('cover.letter') }}">Cover Letter</a>
                    </li>
                    <li class="{{ request()->routeIs('interview') ? 'active' : false }}">
                        <a href="{{ route('interview') }}">Interview</a>
                    </li>
                    <li class="{{ request()->routeIs('job.match') ? 'active' : false }}">
                        <a href="{{ route('job.match') }}">Job Match</a>
                    </li>
                    <li class="{{ request()->routeIs('linkedin.profile') ? 'active' : false }}">
                        <a href="{{ route('linkedin.profile') }}">Linkedin profile</a>
                    </li>
                    <li class="{{ request()->routeIs('category.index') ? 'active' : false }}">
                        <a href="{{ route('category.index') }}">Useful link</a>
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
