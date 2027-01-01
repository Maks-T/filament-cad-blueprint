<div
    wire:ignore
    x-load
    x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('cad-viewer-component', 'maxim-tsatsura/filament-cad-blueprint') }}"
    x-data="cadViewerComponent({ state: @js($state), options: @js($options) })"
    style="height: {{ $height }}; position: relative; border-radius: var(--radius-md, 0.5rem); overflow: hidden; border: 1px solid rgba(128, 128, 128, 0.25);"
>
    <div x-ref="canvas" style="width: 100%; height: 100%;"></div>
    <div x-show="message" x-cloak role="status" style="position: absolute; inset: 0;">
        <div
            x-text="message"
            style="display: flex; align-items: center; justify-content: center; height: 100%; padding: 1rem; text-align: center; opacity: 0.7;"
        ></div>
    </div>
</div>
