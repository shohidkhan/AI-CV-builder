@extends('backend.app')
@section('title', 'Dashboard')
@section('content')
<main>
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-md-12 col-xxl-12">
                <div class="row">
                    <div class="col-12 col-sm-4 col-md-3">
                        <div class="card country-card-warning">
                            <div class="card-body">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="50" height="50" x="0" y="0"
                                    viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve"
                                    class="">
                                    <g>
                                        <path
                                            d="M371.613 227.096v5.795a66.072 66.072 0 0 0 3.39 20.891l13.126 39.378h24.774v-90.839h-16.516c-13.682.001-24.774 11.092-24.774 24.775z"
                                            style="" fill="#5a4146" data-original="#5a4146"></path>
                                        <path
                                            d="m484.684 244.251-13.974 48.91-66.065-57.806c-9.122 0-16.516-7.395-16.516-16.516 0-13.682 11.092-24.774 24.774-24.774h57.806c9.122 0 16.516 7.395 16.516 16.516v15.522a66.042 66.042 0 0 1-2.541 18.148z"
                                            style="" fill="#694b4b" data-original="#694b4b"></path>
                                        <path d="M404.64 317.94h49.548v36.549H404.64z" style="" fill="#e6af78"
                                            data-original="#e6af78"></path>
                                        <path
                                            d="M404.645 333.104c7.659 3.112 16.011 4.864 24.774 4.864s17.115-1.752 24.774-4.864v-15.169h-49.548v15.169z"
                                            style="" fill="#d29b6e" data-original="#d29b6e"></path>
                                        <path
                                            d="m494.031 349.351-39.84-11.382-24.772 16.439-24.774-16.44-39.838 11.383a24.774 24.774 0 0 0-17.968 23.821v60.376a8.258 8.258 0 0 0 8.258 8.258h148.645a8.258 8.258 0 0 0 8.258-8.258v-60.376a24.774 24.774 0 0 0-17.969-23.821z"
                                            style="" fill="#d5dced" data-original="#d5dced" class=""></path>
                                        <path d="M437.677 441.805h-16.516l4.129-87.321h8.258z" style="" fill="#afb9d2"
                                            data-original="#afb9d2"></path>
                                        <path
                                            d="M429.419 326.193c-27.365 0-49.548-22.184-49.548-49.548v-9.675c0-4.38 1.74-8.581 4.837-11.679l14.975-14.975c3.171-3.171 7.507-4.994 11.989-4.853 26.398.833 49.764 6.488 62.537 18.963 3.127 3.054 4.759 7.326 4.759 11.696v10.523c0 27.365-22.184 49.548-49.549 49.548z"
                                            style="" fill="#f0c087" data-original="#f0c087"></path>
                                        <path
                                            d="M404.645 269.018c0-9.526 8-17.098 17.507-16.492 16.671 1.064 41.409 3.85 56.586 11.15-.495-3.484-1.992-6.773-4.529-9.251-12.773-12.475-36.139-18.13-62.537-18.963l-.001.001v-.001c-4.481-.141-8.818 1.683-11.988 4.853l-14.974 14.974a16.513 16.513 0 0 0-4.838 11.679v9.675c0 22.596 15.141 41.621 35.82 47.579-6.883-8.492-11.045-19.272-11.045-31.063l-.001-24.141z"
                                            style="" fill="#e6af78" data-original="#e6af78"></path>
                                        <path
                                            d="M478.968 397.779c0-6.571 2.61-12.872 7.256-17.518l21.257-21.257c2.841 4.061 4.519 8.95 4.519 14.169v60.376a8.258 8.258 0 0 1-8.258 8.258h-24.774v-44.028z"
                                            style="" fill="#c7cfe2" data-original="#c7cfe2"></path>
                                        <path
                                            d="M433.548 371h-8.258a4.13 4.13 0 0 1-4.129-4.129v-12.387h16.516v12.387a4.129 4.129 0 0 1-4.129 4.129z"
                                            style="" fill="#959cb5" data-original="#959cb5"></path>
                                        <path
                                            d="M429.419 354.409 415.422 365.1a4.955 4.955 0 0 1-7.354-1.558l-12.556-22.93 5.054-7.709a3.303 3.303 0 0 1 5.009-.611l23.844 22.117zM429.419 354.409l13.997 10.692a4.955 4.955 0 0 0 7.354-1.558l12.556-22.93-5.054-7.709a3.303 3.303 0 0 0-5.009-.611l-23.844 22.116z"
                                            style="" fill="#c7cfe2" data-original="#c7cfe2"></path>
                                        <path
                                            d="M147.822 322.745c-7.057-18.698-12.654-50.841-13.863-67.576-2.3-31.846-26.299-57.806-58.741-57.806s-56.441 25.961-58.741 57.806c-1.209 16.734-6.806 48.878-13.863 67.576-1.555 4.122.24 8.667 4.299 10.507 7.562 3.427 23.685 10.141 43.13 12.756h50.349c19.354-2.621 35.59-9.339 43.13-12.756 4.06-1.84 5.855-6.385 4.3-10.507z"
                                            style="" fill="#5a4146" data-original="#5a4146"></path>
                                        <path
                                            d="M143.523 333.253c4.058-1.84 5.854-6.385 4.298-10.507-7.056-18.698-12.654-50.841-13.862-67.576-2.299-31.846-26.299-57.806-58.74-57.806l-.245.001c-24.893.101-33.69 34.05-12.261 46.717 1.287.761 2.112 1.127 2.112 1.127l18.769 100.8h16.799c19.354-2.623 35.59-9.34 43.13-12.756z"
                                            style="" fill="#694b4b" data-original="#694b4b"></path>
                                        <path
                                            d="m134.95 362.588-26.724-13.361a16.516 16.516 0 0 1-9.13-14.774l.002-24.775h-49.55v24.776a16.515 16.515 0 0 1-9.13 14.772l-26.724 13.362A24.771 24.771 0 0 0 0 384.745v48.802a8.258 8.258 0 0 0 8.258 8.258h132.129a8.258 8.258 0 0 0 8.258-8.258v-48.801a24.773 24.773 0 0 0-13.695-22.158z"
                                            style="" fill="#e6af78" data-original="#e6af78"></path>
                                        <path
                                            d="M74.323 342.709c8.892 0 17.409-1.833 25.217-5.096-.205-1.041-.444-2.076-.444-3.161l.002-24.775h-49.55v24.776c0 1.091-.239 2.131-.446 3.176 7.813 3.246 16.326 5.08 25.221 5.08z"
                                            style="" fill="#d29b6e" data-original="#d29b6e"></path>
                                        <path
                                            d="m134.95 362.588-19.038-9.519c-8.828 13.632-24.139 22.673-41.589 22.673s-32.762-9.041-41.59-22.674l-19.038 9.52A24.772 24.772 0 0 0 0 384.745v48.802a8.258 8.258 0 0 0 8.258 8.258h132.129a8.258 8.258 0 0 0 8.258-8.258v-48.801a24.773 24.773 0 0 0-13.695-22.158z"
                                            style="" fill="#d5dced" data-original="#d5dced" class=""></path>
                                        <path
                                            d="M74.323 326.193c-25.192 0-45.992-18.8-49.137-43.135-.456-3.526 1.239-6.983 4.413-8.584 3.802-1.918 9.327-5.152 14.617-9.872 5.891-5.256 9.347-10.799 11.299-14.868 1.681-3.504 5.545-5.486 9.311-4.525 29.076 7.416 48.871 22.543 56.053 28.719 1.928 1.658 3.039 4.103 2.841 6.639-2.001 25.53-23.352 45.626-49.397 45.626z"
                                            style="" fill="#f0c087" data-original="#f0c087"></path>
                                        <path
                                            d="M120.878 273.927c-7.181-6.176-26.977-21.303-56.053-28.719-3.766-.961-7.63 1.021-9.311 4.525-1.478 3.082-3.921 7.008-7.546 11.016l-.005.028c-1.125 1.275-2.323 2.553-3.747 3.825-5.29 4.721-10.815 7.954-14.617 9.872-3.174 1.601-4.868 5.059-4.413 8.585 2.825 21.855 19.927 39.251 41.625 42.569-9.887-6.726-17.262-15.976-17.262-32.466v-11.776c1.876-1.385 3.765-2.766 5.663-4.46a65.745 65.745 0 0 0 11.81-13.933c22.243 6.941 37.323 18.502 43.04 23.418 1.565 1.372 5.449 4.952 9.993 9.215 1.955-4.705 3.248-9.753 3.663-15.058.199-2.537-.912-4.982-2.84-6.641z"
                                            style="" fill="#e6af78" data-original="#e6af78"></path>
                                        <path
                                            d="M5.034 369.859C1.853 374.081 0 379.26 0 384.745v48.802a8.258 8.258 0 0 0 8.258 8.258h24.774v-41.61c0-5.017-2.281-9.763-6.199-12.897L5.034 369.859z"
                                            style="" fill="#c7cfe2" data-original="#c7cfe2"></path>
                                        <path
                                            d="m374.643 351.318-69.095-25.126L256 342.709l-49.548-16.516-69.095 25.126a33.032 33.032 0 0 0-21.744 31.043v51.186a8.258 8.258 0 0 0 8.258 8.258h264.258a8.258 8.258 0 0 0 8.258-8.258v-51.186a33.031 33.031 0 0 0-21.744-31.044z"
                                            style="" fill="#8973EA" data-original="#8973EA" class=""></path>
                                        <path d="m247.349 359.226-7.865 82.579h33.032l-7.865-82.579z" style=""
                                            fill="#707487" data-original="#707487"></path>
                                        <path
                                            d="M264.67 370.571h-17.34a5.78 5.78 0 0 1-5.781-5.781v-22.081h28.901v22.081a5.78 5.78 0 0 1-5.78 5.781z"
                                            style="" fill="#5b5d6e" data-original="#5b5d6e"></path>
                                        <path
                                            d="M387.498 359.855c5.576 5.985 8.889 13.956 8.889 22.506v51.186a8.258 8.258 0 0 1-8.258 8.258h-41.29v-27.608c0-8.761 3.48-17.163 9.675-23.357l30.984-30.985z"
                                            style="" fill="#8973EA" data-original="#8973EA"></path>
                                        <path
                                            d="M346.839 155.889v-69.18c0-9.122-7.395-16.516-16.516-16.516h-99.097c-36.486 0-66.065 29.578-66.065 66.065v19.631a82.572 82.572 0 0 0 4.238 26.114l2.749 8.247a24.772 24.772 0 0 1 1.271 7.834v4.238H338.58v-4.238c0-2.663.429-5.308 1.271-7.834l2.749-8.247a82.553 82.553 0 0 0 4.239-26.114z"
                                            style="" fill="#5a4146" data-original="#5a4146"></path>
                                        <path
                                            d="M206.452 103.741c0 18.528 15.02 33.548 33.548 33.548h4.645l2.242 65.032h91.693v-4.238c0-2.663.429-5.308 1.271-7.834l2.749-8.247a82.572 82.572 0 0 0 4.238-26.114V86.709c0-9.122-7.395-16.516-16.516-16.516H240c-18.528 0-33.548 15.02-33.548 33.548z"
                                            style="" fill="#694b4b" data-original="#694b4b"></path>
                                        <path d="M206.45 268.39h99.1v74.32h-99.1z" style="" fill="#e6af78"
                                            data-original="#e6af78"></path>
                                        <path
                                            d="M206.452 296.31c14.588 8.451 31.477 13.366 49.548 13.366s34.961-4.915 49.548-13.366v-27.924h-99.097l.001 27.924z"
                                            style="" fill="#d29b6e" data-original="#d29b6e"></path>
                                        <path
                                            d="m256 342.709-26.338 26.338c-3.54 3.54-9.391 3.141-12.417-.847l-27.309-35.984 7.143-15.053c2.108-4.442 7.606-6.07 11.792-3.49L256 342.709zM256 342.709l26.338 26.338c3.54 3.54 9.391 3.141 12.417-.847l27.309-35.984-7.143-15.053c-2.108-4.442-7.606-6.07-11.792-3.49L256 342.709z"
                                            style="" fill="#8973EA" data-original="#8973EA"></path>
                                        <path
                                            d="M256 293.161c-45.608 0-82.581-36.973-82.581-82.581v-9.675c0-4.38 1.74-8.581 4.837-11.679l6.841-6.841a16.516 16.516 0 0 0 4.837-11.679V150.91c0-3.824 2.568-7.146 6.289-8.025 19.531-4.613 80.308-15.54 121.669 14.88 2.686 1.975 4.171 5.22 4.171 8.554v4.387c0 4.38 1.74 8.581 4.837 11.679l6.841 6.841a16.516 16.516 0 0 1 4.837 11.679v9.675c.003 45.608-36.97 82.581-82.578 82.581z"
                                            style="" fill="#f0c087" data-original="#f0c087"></path>
                                        <path
                                            d="M317.893 157.766c-29.09-21.395-67.731-22.321-94.925-19.392-11.471 1.235-20.949 3.144-26.743 4.512-3.721.879-6.289 4.201-6.289 8.025v19.795c0 4.381-1.74 8.582-4.838 11.68l-6.841 6.841a16.517 16.517 0 0 0-4.838 11.68v9.674c0 42.224 31.71 76.985 72.602 81.92-14.249-14.839-23.054-34.948-23.054-57.146v-60.361c0-8.369 6.223-15.363 14.526-16.404 19.818-2.485 56.116-3.979 84.57 12.118v-4.388c.002-3.334-1.486-6.58-4.17-8.554z"
                                            style="" fill="#e6af78" data-original="#e6af78"></path>
                                        <path
                                            d="M124.502 359.855c-5.576 5.985-8.889 13.956-8.889 22.506v51.186a8.258 8.258 0 0 0 8.258 8.258h41.29v-27.608c0-8.761-3.48-17.163-9.675-23.357l-30.984-30.985z"
                                            style="" fill="#8973EA" data-original="#8973EA"></path>
                                    </g>
                                </svg>
                                <div class="mt-3">
                                    <h6 class="mb-0">Users</h6>
                                    <p class="mb-0">10</p>
                                </div>
                                <i class="iconoir-language icon-bg text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <div class="card country-card-info">
                            <div class="card-body ">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="50" height="50" x="0" y="0"
                                    viewBox="0 0 64 64" style="enable-background:new 0 0 512 512" xml:space="preserve"
                                    class="">
                                    <g>
                                        <path fill="#f7fdff" fill-rule="evenodd"
                                            d="M50.107 2.85H10.605a1.37 1.37 0 0 0-1.366 1.366v40.347h42.237V4.216c0-.75-.616-1.365-1.37-1.365z"
                                            clip-rule="evenodd" opacity="1" data-original="#f7fdff">
                                        </path>
                                        <path fill="#8973EA" fill-rule="evenodd"
                                            d="M9.24 44.563V14.369H4.136A2.142 2.142 0 0 0 2 16.506v28.057zM57.677 44.563V16.506c0-.02-.003-.045-.003-.07l-6.198 9.428v18.699z"
                                            clip-rule="evenodd" opacity="1" data-original="#8973EA">
                                        </path>
                                        <path fill="#d6d6d6" fill-rule="evenodd"
                                            d="M51.476 44.563H2v3.426c0 1.175.96 2.14 2.136 2.14H55.538c1.175 0 2.14-.965 2.14-2.14v-3.426z"
                                            clip-rule="evenodd" opacity="1" data-original="#d6d6d6">
                                        </path>
                                        <path fill="#b3b3b3" fill-rule="evenodd"
                                            d="M35.02 50.128H24.655l-1.359 5.034h13.084z" clip-rule="evenodd"
                                            opacity="1" data-original="#b3b3b3">
                                        </path>
                                        <path fill="#d6d6d6" fill-rule="evenodd"
                                            d="M36.38 55.162H18.485a3.004 3.004 0 0 0-2.993 2.994v1.62c0 .754.619 1.373 1.376 1.373h25.94c.754 0 1.372-.619 1.372-1.372v-1.621a3.002 3.002 0 0 0-2.993-2.994z"
                                            clip-rule="evenodd" opacity="1" data-original="#d6d6d6">
                                        </path>
                                        <path fill="#ffe366" fill-rule="evenodd"
                                            d="m51.009 14.37-6.904 10.495-3.325 5.057 5.604 3.686 5.092-7.744 6.198-9.427 4.024-6.116c.204-.31.3-.66.3-1.006v-.007c0-.601-.29-1.189-.826-1.541l-2.523-1.66a1.848 1.848 0 0 0-2.551.53l-4.622 7.027z"
                                            clip-rule="evenodd" opacity="1" data-original="#ffe366">
                                        </path>
                                        <path fill="#d6d6d6" fill-rule="evenodd"
                                            d="m46.384 33.608-5.604-3.686-.204 1.29-.999 6.33c-.004.003-.004.01 0 .013.004.194.142.27.29.177z"
                                            clip-rule="evenodd" opacity="1" data-original="#d6d6d6">
                                        </path>
                                        <path fill="#b3b3b3" fill-rule="evenodd"
                                            d="m44.347 32.27-2.654 1.68-1.722 1.089-.394 2.503c-.004.003-.004.01 0 .013 0 .152.086.232.194.215a.313.313 0 0 0 .096-.038l6.517-4.125z"
                                            clip-rule="evenodd" opacity="1" data-original="#b3b3b3">
                                        </path>
                                        <path fill="#fac852" fill-rule="evenodd"
                                            d="m49.44 24.526-5.092 7.744 2.036 1.337 5.092-7.743 6.198-9.427 4.024-6.116c.204-.31.3-.66.3-1.006v-.007c0-.601-.29-1.189-.826-1.541l-2.036-1.338c.536.352.83.94.83 1.541v.007c0 .346-.097.695-.301 1.006l-3.588 5.455-.436.66-4.165 6.337z"
                                            clip-rule="evenodd" opacity="1" data-original="#fac852">
                                        </path>
                                        <path fill="#919191" fill-rule="evenodd"
                                            d="m24.654 50.128-.678 2.517h7.018c1.258 0 1.32.681 1.635 1.85l.18.667h3.57l-1.358-5.034z"
                                            clip-rule="evenodd" opacity="1" data-original="#919191">
                                        </path>
                                        <path fill="#b3b3b3" fill-rule="evenodd"
                                            d="M36.521 55.162a3.004 3.004 0 0 1 2.994 2.994v1.62c0 .751-.612 1.366-1.362 1.373h4.656c.754 0 1.373-.619 1.373-1.372v-1.621a3.002 3.002 0 0 0-2.994-2.994z"
                                            clip-rule="evenodd" opacity="1" data-original="#b3b3b3">
                                        </path>
                                        <path fill="#dbf4fc" fill-rule="evenodd"
                                            d="M41.627 2.85a40.408 40.408 0 0 1 2.046 7.575c.204 1.206.367 2.437.477 3.696.087.072.16.155.218.248.17.256.246.578.246.906v.612c0 .467-.11.83-.294 1.103a52.153 52.153 0 0 1-.37 7.875c-.01.097-.024.197-.035.294l.19-.294 6.904-10.496.467-.705V4.216c0-.75-.616-1.365-1.37-1.365zM41.025 36.995a48.034 48.034 0 0 1-3.55 7.568h14v-18.7l-5.091 7.745z"
                                            clip-rule="evenodd" opacity="1" data-original="#dbf4fc">
                                        </path>
                                        <path fill="#b3b3b3" fill-rule="evenodd"
                                            d="M51.476 44.563h-14a42.136 42.136 0 0 1-3.859 5.565h21.921c1.175 0 2.14-.964 2.14-2.14v-3.425h-6.202z"
                                            clip-rule="evenodd" opacity="1" data-original="#b3b3b3">
                                        </path>
                                        <path
                                            d="m61.722 6.931-2.524-1.66a2.848 2.848 0 0 0-3.937.816l-2.786 4.236V4.215a2.37 2.37 0 0 0-2.368-2.365H10.605A2.368 2.368 0 0 0 8.24 4.216v9.154H4.137a3.14 3.14 0 0 0-3.136 3.136v31.483a3.142 3.142 0 0 0 3.136 3.14h19.21l-.818 3.033h-4.042a3.999 3.999 0 0 0-3.994 3.994v1.62a2.377 2.377 0 0 0 2.375 2.373H42.81a2.375 2.375 0 0 0 2.372-2.372v-1.621a3.998 3.998 0 0 0-3.993-3.994h-4.042l-.82-3.033h19.212a3.143 3.143 0 0 0 3.14-3.14l-.004-31.249 3.86-5.87a2.849 2.849 0 0 0-.812-3.939zM10.24 4.216a.37.37 0 0 1 .365-.365h39.502c.2 0 .368.167.368.365v9.147l-6.908 10.502H16.326a1 1 0 1 0 0 2h25.926l-2.308 3.508a1.037 1.037 0 0 0-.151.394l-.07.445H16.324a1 1 0 1 0 0 2h23.082l-.686 4.344H16.326a1 1 0 1 0 0 2h22.76c.026.017.045.04.072.056.179.105.376.158.578.158.223 0 .45-.064.666-.193l6.517-4.124c.112-.072.227-.185.3-.296l3.256-4.95v14.356H10.24zM41.526 31.61l2.687 1.767.326.214-3.695 2.34zM3.001 16.506c0-.627.51-1.137 1.136-1.137H8.24v28.194H3zM36.38 56.162h4.808c1.099 0 1.993.894 1.993 1.994v1.62c0 .203-.17.373-.372.373H16.87a.379.379 0 0 1-.376-.372v-1.621c0-1.1.894-1.994 1.994-1.994h4.808zm-11.78-2 .819-3.033h8.836l.82 3.033zm30.938-5.033h-51.4A1.14 1.14 0 0 1 3 47.989v-2.426h53.676v2.426c0 .618-.521 1.14-1.14 1.14zm-3.063-5.566V26.165l4.199-6.384.003 23.782zm8.387-33.791-14.764 22.45-3.933-2.586 14.768-22.45a.844.844 0 0 1 1.166-.244l2.524 1.66a.856.856 0 0 1 .239 1.17z"
                                            fill="#000000" opacity="1" data-original="#000000" class="">
                                        </path>
                                        <path
                                            d="M16.671 18.633h2.386a2.655 2.655 0 0 0 2.652-2.653v-.3c0-.878-.433-1.652-1.092-2.135.171-.35.277-.738.277-1.153v-.332a2.639 2.639 0 0 0-2.636-2.635h-1.59c-.74 0-1.342.602-1.342 1.342v6.52c0 .742.603 1.346 1.345 1.346zm.654-7.208h.933c.345 0 .636.29.636.635v.332a.644.644 0 0 1-.636.635h-.933zm0 3.602H19.057c.36 0 .652.293.652.653v.3c0 .36-.293.653-.652.653h-1.731zM25.08 18.633h2.927a1 1 0 1 0 0-2h-1.928v-6.208a1 1 0 1 0-2 0v7.208a1 1 0 0 0 1 1zM33.071 18.633h1.044c1.33 0 2.41-1.083 2.41-2.414v-4.384c0-1.329-1.08-2.41-2.41-2.41h-1.044a2.413 2.413 0 0 0-2.41 2.41v4.384a2.414 2.414 0 0 0 2.41 2.414zm-.41-6.798c0-.222.188-.41.41-.41h1.044c.223 0 .41.188.41.41v4.384a.417.417 0 0 1-.41.414h-1.044a.417.417 0 0 1-.41-.414zM41.34 18.633h1.67c1.533 0 2.604-1.13 2.604-2.746v-.612c0-1.44-.964-2.445-2.345-2.445h-.44a1 1 0 1 0 0 2h.44c.161 0 .345 0 .345.445v.612c0 .655-.291.746-.605.746h-1.67c-.272 0-.316-.482-.316-.487v-3.955c0-.381.139-.766.448-.766h2.573a1 1 0 1 0 0-2H41.47c-1.395 0-2.448 1.19-2.448 2.766v3.955c0 1.032.719 2.487 2.317 2.487z"
                                            fill="#000000" opacity="1" data-original="#000000" class="">
                                        </path>
                                    </g>
                                </svg>
                                <div class="mt-3">
                                    <h6 class="mb-0">Blogs</h6>
                                    <p class="text-primary f-w-600 mb-0">3</p>
                                </div>
                            </div>
                            <i class="iconoir-language icon-bg text-white"></i>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <div class="card country-card-danger">
                            <div class="card-body">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="50" height="50" x="0" y="0"
                                    viewBox="0 0 48 48" style="enable-background:new 0 0 512 512" xml:space="preserve"
                                    class="">
                                    <g>
                                        <linearGradient id="c" x1="11.694" x2="32.904" y1="3.002" y2="14.009"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#3e4154"></stop>
                                            <stop offset="1" stop-color="#1b2129"></stop>
                                        </linearGradient>
                                        <linearGradient id="a" x1="24" x2="24" y1="27.548" y2="48.275"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#8973EA"></stop>
                                            <stop offset="1" stop-color="#8973EA"></stop>
                                        </linearGradient>
                                        <linearGradient id="d" x1="24" x2="24" y1="34.618" y2="47.709"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#8973EA"></stop>
                                            <stop offset="1" stop-color="#8973EA"></stop>
                                        </linearGradient>
                                        <linearGradient id="e" x1="13.043" x2="17.801" y1="37.993" y2="39.943"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#fff"></stop>
                                            <stop offset="1" stop-color="#dadfe0"></stop>
                                        </linearGradient>
                                        <linearGradient id="f" x1="24" x2="24" y1="27.166" y2="34.66"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#6fc6fc"></stop>
                                            <stop offset="1" stop-color="#50a7f6"></stop>
                                        </linearGradient>
                                        <linearGradient id="g" x1="19.655" x2="28.827" y1="26.465" y2="30.936"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#f1d2bd"></stop>
                                            <stop offset="1" stop-color="#feb592"></stop>
                                        </linearGradient>
                                        <linearGradient id="b" x1="31.5" x2="31.5" y1="19.255" y2="23.77"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#c6cbcc"></stop>
                                            <stop offset="1" stop-color="#9fa5a6"></stop>
                                        </linearGradient>
                                        <linearGradient xlink:href="#a" id="h" x1="34" x2="34" y1="12.261" y2="20.068">
                                        </linearGradient>
                                        <linearGradient xlink:href="#a" id="i" x1="14" x2="14" y1="12.261" y2="20.068">
                                        </linearGradient>
                                        <linearGradient id="j" x1="24" x2="24" y1="9.624" y2="29.098"
                                            gradientUnits="userSpaceOnUse">
                                            <stop offset="0" stop-color="#f1d2bd"></stop>
                                            <stop offset=".314" stop-color="#f2cfb9"></stop>
                                            <stop offset=".608" stop-color="#f5c7ad"></stop>
                                            <stop offset=".894" stop-color="#fbbb9b"></stop>
                                            <stop offset="1" stop-color="#feb592"></stop>
                                        </linearGradient>
                                        <linearGradient xlink:href="#b" id="k" x1="30" x2="30" y2="23.77">
                                        </linearGradient>
                                        <linearGradient xlink:href="#a" id="l" x1="26" x2="26" y1="20.898" y2="24.569">
                                        </linearGradient>
                                        <path fill="url(#c)"
                                            d="M12.787 12.642c-2.299-5.057.861-8.872 4.035-10.136v.008c.039-.49.103-.931.17-1.302A1.485 1.485 0 0 1 18.458 0h9.407c5.853 0 9.694 6.826 7.52 12.802l-1.486 4.087H14.718l-1.93-4.246z"
                                            opacity="1" data-original="url(#c)" class=""></path>
                                        <path fill="url(#a)"
                                            d="M38 48H10a4.98 4.98 0 0 1-3.842-1.806 4.991 4.991 0 0 1-1.071-4.118l1.421-7.571c.491-2.648 2.422-4.741 5.037-5.46l6.933-1.889a21.011 21.011 0 0 1 11.045 0l6.931 1.889h.002c2.615.719 4.546 2.812 5.038 5.462l1.419 7.568a4.994 4.994 0 0 1-1.07 4.119A4.98 4.98 0 0 1 38.001 48z"
                                            opacity="1" data-original="url(#a)"></path>
                                        <path fill="url(#d)50" d="M23 32h2v16h-2z" opacity="1"
                                            data-original="url(#d)50"></path>
                                        <path fill="url(#e)" d="M17 40h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2z" opacity="1"
                                            data-original="url(#e)"></path>
                                        <path fill="url(#f)"
                                            d="M22 26h4a7 7 0 0 1 7 7 2 2 0 0 1-2 2H17a2 2 0 0 1-2-2 7 7 0 0 1 7-7z"
                                            opacity="1" data-original="url(#f)"></path>
                                        <path fill="url(#g)" d="M19 24.04V30a5 5 0 0 0 10 0v-5.96z" opacity="1"
                                            data-original="url(#g)"></path>
                                        <path fill="url(#b)"
                                            d="M33.001 24H28a1 1 0 1 1 0-2h5.001c.552 0 1-.449 1-1v-3a1 1 0 1 1 2 0v3c0 1.654-1.346 3-3 3z"
                                            opacity="1" data-original="url(#b)"></path>
                                        <path fill="url(#h)"
                                            d="M34 20h-2a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h2c1.654 0 3 1.346 3 3v2c0 1.654-1.346 3-3 3z"
                                            opacity="1" data-original="url(#h)"></path>
                                        <path fill="url(#i)"
                                            d="M11 17v-2c0-1.654 1.346-3 3-3h2a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2c-1.654 0-3-1.346-3-3z"
                                            opacity="1" data-original="url(#i)" class=""></path>
                                        <path fill="url(#j)"
                                            d="M15 20v-7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v7a7.242 7.242 0 0 1-2.121 5.121l-1.757 1.757a7.242 7.242 0 0 1-10.242 0l-1.757-1.757A7.242 7.242 0 0 1 15.002 20z"
                                            opacity="1" data-original="url(#j)" class=""></path>
                                        <path fill="url(#k)" d="M33.001 24H28a1 1 0 1 1 0-2h5.001z" opacity="1"
                                            data-original="url(#k)"></path>
                                        <rect width="6" height="4" x="23" y="21" fill="url(#l)" rx="2" opacity="1"
                                            data-original="url(#l)"></rect>
                                    </g>
                                </svg>
                                <div class="mt-3">
                                    <h6 class="mb-0">Services</h6>
                                    <p class="f-w-600 mb-0">3</p>
                                </div>
                                <i class="iconoir-language icon-bg text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <div class="card country-card-info">
                            <div class="card-body">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="50" height="50" x="0" y="0"
                                    viewBox="0 0 66 66" style="enable-background:new 0 0 512 512" xml:space="preserve"
                                    class="">
                                    <g>
                                        <path fill="#1c8fc7" d="M60.94 27.81H37.61l-2.96 23.05H63.9z" opacity="1"
                                            data-original="#1c8fc7"></path>
                                        <path fill="#49a5d2"
                                            d="M63.9 50.86H34.65l-.08.62a5.993 5.993 0 0 0 5.95 6.76h17.51c3.62 0 6.41-3.18 5.95-6.76z"
                                            opacity="1" data-original="#49a5d2"></path>
                                        <path
                                            d="M46.63 30.69a1 1 0 0 0-.84-.45H37.3l-2.65 20.62-.08.62c-.46 3.58 2.34 6.76 5.95 6.76h6.73V43.85c0-.55.45-1 1-1h4.47c.79 0 1.27-.88.84-1.55z"
                                            opacity="1" fill="#00000008" data-original="#00000008"></path>
                                        <circle cx="43.12" cy="34.24" r="2" fill="#ffffff" opacity="1"
                                            data-original="#ffffff"></circle>
                                        <circle cx="55.43" cy="34.24" r="2" fill="#ffffff" opacity="1"
                                            data-original="#ffffff"></circle>
                                        <path fill="#2b2a3a"
                                            d="M55.43 32.99c-.41 0-.75-.34-.75-.75v-7.32c0-2.98-2.43-5.41-5.41-5.41s-5.41 2.43-5.41 5.41v7.32c0 .41-.34.75-.75.75s-.75-.34-.75-.75v-7.32c0-3.81 3.1-6.91 6.91-6.91s6.91 3.1 6.91 6.91v7.32c0 .41-.33.75-.75.75z"
                                            opacity="1" data-original="#2b2a3a"></path>
                                        <circle cx="31.26" cy="16.63" r="8.87" fill="#8973EA" opacity="1"
                                            data-original="#8973EA"></circle>
                                        <path fill="#ffffff"
                                            d="M36.26 15.88h-4.25v-4.25c0-.41-.34-.75-.75-.75s-.75.34-.75.75v4.25h-4.25c-.41 0-.75.34-.75.75s.34.75.75.75h4.25v4.25c0 .41.34.75.75.75s.75-.34.75-.75v-4.25h4.25c.41 0 .75-.34.75-.75s-.34-.75-.75-.75z"
                                            opacity="1" data-original="#ffffff"></path>
                                        <path fill="#ffd683" d="M50.87 40.85h-24.7l-5.62-8.61h24.7z" opacity="1"
                                            data-original="#ffd683"></path>
                                        <path fill="#ffc040" d="m26.17 40.85-5.62-8.61v26h24.7V40.85z" opacity="1"
                                            data-original="#ffc040"></path>
                                        <path fill="#ffd683" d="M1.97 40.85h12.97l5.61-8.61H7.59z" opacity="1"
                                            data-original="#ffd683"></path>
                                        <path fill="#e5ac39" d="M14.94 40.85H7.59v17.39h12.96v-26z" opacity="1"
                                            data-original="#e5ac39"></path>
                                    </g>
                                </svg>
                                <div class="mt-3">
                                    <h6 class="mb-0">Products</h6>
                                    <p class="f-w-600 mb-0">30</p>
                                </div>
                                <i class="iconoir-language icon-bg text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center w-full">
                        <h5 class="mb-0">Latest Users</h5>
                        <div>
                            <a href="">See All</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body px-0">
                            <div class="table-responsive app-scroll">
                                <table class="table align-middle top-products-table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Role</th>
                                            <th scope="col">Joined At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <h6 class="mb-0">Wireless Headphones</h6>
                                                </div>
                                            </td>
                                            <td><span class="badge text-light-success f-s-12 f-w-700">250</span>
                                            </td>
                                            <td class="f-w-600 text-dark">$5,000</td>
                                            <td class="text-warning-dark f-w-600"><i
                                                    class="iconoir-star-solid text-warning me-1"></i>4.8
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Current Month User Overview</h5>
                        </div>
                        <div class="card">
                            <div class="card-body p-0">
                                <div>
                                    <div id="productOverview"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection