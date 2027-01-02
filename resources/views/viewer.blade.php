<div
    wire:ignore
    x-load
    x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('cad-viewer-component', 'maxim-tsatsura/filament-cad-blueprint') }}"
    x-data="cadViewerComponent({ state: @js($state), options: @js($options) })"
    x-on:cad-zoom-to.window="zoomTo($event.detail)"
    style="height: {{ $height }}; position: relative; border-radius: var(--radius-md, 0.5rem); overflow: hidden; border: 1px solid rgba(128, 128, 128, 0.25);"
>
    <div x-ref="canvas" style="width: 100%; height: 100%;"></div>
</div>
