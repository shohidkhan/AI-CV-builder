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
                                        <label for="question" class="form-label fw-bold">Question</label>
                                        <textarea type="text" id="question" class="form-control" wire:model="question"
                                            placeholder="Enter your question here" rows="5"></textarea>
                                        @if ($errors->has('question'))
                                        <div style="color: red">{{ $errors->first('question') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="answer" class="form-label fw-bold">Answer</label>
                                        <textarea type="text" id="answer" class="form-control" wire:model="answer"
                                            placeholder="Enter your answer here" rows="5"></textarea>
                                        @if ($errors->has('answer'))
                                        <div style="color: red">{{ $errors->first('answer') }}</div>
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
                                    <label for="question" class="form-label fw-bold">Question</label>
                                    <p class="form-control">{{ $question }}</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="answer" class="form-label fw-bold">Answer</label>
                                    <p class="form-control">{{ $answer }}</p>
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
