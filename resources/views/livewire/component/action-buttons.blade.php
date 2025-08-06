<div class="action-buttons d-flex justify-content-end align-items-center gap-1">
    @isset ( $viewLink )
    <a href="{{ $viewLink }}" style="font-size: 1.2rem; color: #000;">
        <i class="iconoir-eye me-2"></i>
    </a>
    @endif

    @isset ( $editLink )
    <a href="{{ $editLink }}" style="font-size: 1.2rem; color: green;">
        <i class="iconoir-edit me-2"></i>
    </a>
    @endif

    @isset ( $deleteLink )
    <a wire:click="deleteAlert({{ $deleteLink }})" style="font-size: 1.2rem; color: red; cursor: pointer;">
        <i class="iconoir-trash"></i>
    </a>
    @endif
</div>
