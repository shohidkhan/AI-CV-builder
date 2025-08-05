<nav>
    <div class="app-logo">
        <a class="logo d-inline-block" href="index.html">
            <img alt="#" src="{{ asset($systemSetting->logo ?? 'backend/media/logos/logo-default.svg') }}">
        </a>

        <span class="bg-light-primary toggle-semi-nav">
            <i class="ti ti-chevrons-right f-s-20"></i>
        </span>
    </div>
    <div class="app-nav" id="app-simple-bar">
        <ul class="main-nav p-0 mt-2">
            <li class="menu-title">
                <span>Dashboard</span>
            </li>
            <li>
                <a aria-expanded="false" class="" data-bs-toggle="collapse" href="#dashboard">
                    <i class="iconoir-home-alt"></i>
                    dashboard
                    <span class="badge text-primary-dark bg-primary-300  badge-notification ms-2">4</span>
                </a>
                <ul class="collapse" id="dashboard">
                    <li><a href="index.html">Project</a></li>
                    <li><a href="ecommerce_dashboard.html">Ecommerce</a></li>
                </ul>
            </li>
            <li class="no-sub">
                <a class="" href="misc.html">
                    <i class="iconoir-bookmark-book"></i> Misc
                </a>
            </li>
            <li class="menu-title"><span>Map & Charts </span></li>
            <li>
                <a aria-expanded="false" class="" data-bs-toggle="collapse" href="#chart">
                    <i class="iconoir-lifebelt"></i> Chart
                </a>
                <ul class="collapse" id="chart">


                    <li><a href="chart_js.html">Chart js</a></li>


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
            </li>
        </ul>
    </div>

    <div class="menu-navs">
        <span class="menu-previous"><i class="ti ti-chevron-left"></i></span>
        <span class="menu-next"><i class="ti ti-chevron-right"></i></span>
    </div>

</nav>