<div>
    @section('title', $primaryName ?? 'Admin Dashboard')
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
            <div class=" p-3">
                <form wire:submit='save()' method="POST" class="form-horizontal" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-12 bg-white p-3">
                            <div>
                            {{-- {{ dd($action)}} --}}
                                <h4 class="main-title mb-3">
                                    @if ($action == 'create')
                                    Create {{ $primaryName ?? "Admin Dashboard" }}
                                    @elseif($action == 'edit')
                                    Edit {{ $primaryName ?? "Admin Dashboard" }}
                                    @else
                                    Edit {{ $primaryName ?? "Admin Dashboard" }}
                                    @endif
                                </h4>
                            </div>
                            {{-- @dd($action) --}}
                            @if ($action !== 'view')
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label fw-bold">Link Name</label>
                                            <input type="text" id="page_title" class="form-control"
                                                wire:model="name" placeholder="Enter your template name here"
                                                rows="5">
                                            @if ($errors->has('name'))
                                            <div style="color: red">{{ $errors->first('name') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-start">
                                        <button class="btn btn-primary" type="submit">Save</button>
                                    </div>
                                </div>

                            @else
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            {{ $page_title }}
                                            <hr>
                                            <p>{!! $page_content !!}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>


                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

@push('script')
<script>
    $('#page_content').trumbowyg()
</script>
@endpush

