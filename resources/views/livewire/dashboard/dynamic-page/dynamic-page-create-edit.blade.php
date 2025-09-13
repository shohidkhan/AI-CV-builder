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
            <div class="bg-white p-3">
                <div class="row">
                    <div class="col-12">
                        <div>
                            <h4 class="main-title mb-3">
                                @if ($action == 'create')
                                Create {{ $primaryName ?? "Admin Dashboard" }}
                                @elseif($action == 'edit')
                                Edit {{ $primaryName ?? "Admin Dashboard" }}
                                @else
                                View {{ $primaryName ?? "Admin Dashboard" }}
                                @endif
                            </h4>
                        </div>
                        @if ($action !== 'view')
                        <form wire:submit='save()' method="POST" class="form-horizontal" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="page_title" class="form-label fw-bold">Page Title</label>
                                        <textarea type="text" id="page_title" class="form-control"
                                            wire:model="page_title" placeholder="Enter your page title here"
                                            rows="5"></textarea>
                                        @if ($errors->has('page_title'))
                                        <div style="color: red">{{ $errors->first('page_title') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="page_content" class="form-label fw-bold">Page Content</label>
                                        <div wire:ignore>
                                            <textarea type="text" id="page_content" class="form-control"
                                                wire:model="page_content" placeholder="Enter your page content here"
                                                rows="5"></textarea>
                                        </div>
                                        @if ($errors->has('page_content'))
                                        <div style="color: red">{{ $errors->first('page_content') }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-start">
                                    <button class="btn btn-primary" type="submit">Save</button>
                                </div>
                            </div>
                        </form>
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
            </div>
        </div>
    </main>
</div>

@push('script')
{{-- <script>
    $('#page_content').trumbowyg()
</script> --}}


<script>
    $(document).ready(function() {
        $('#page_content').summernote();
    });
  </script>
@endpush
