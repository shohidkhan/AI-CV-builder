@props(['component', 'tableName', 'primaryKey', 'isTailwind', 'isBootstrap','isBootstrap4', 'isBootstrap5'])
<div wire:key="{{ $tableName }}-wrapper">
    <div {{ $attributes->merge($this->getComponentWrapperAttributes()) }}
        @if ($this->hasRefresh()) wire:poll{{ $this->getRefreshOptions() }} @endif
        @if ($this->isFilterLayoutSlideDown()) wire:ignore.self @endif>

        <div class="bg-white p-3 ronded shadow-md ">
            @if ($this->debugIsEnabled())
            @include('livewire-tables::includes.debug')
            @endif
            @if ($this->offlineIndicatorIsEnabled())
            @include('livewire-tables::includes.offline')
            @endif

            {{ $slot }}
        </div>
    </div>
</div>