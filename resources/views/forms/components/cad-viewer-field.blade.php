<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    @include('filament-cad-blueprint::viewer', [
        'height' => $getHeight(),
        'state' => null,
        'options' => [...$getViewerOptions(), 'statePath' => $getStatePath()],
    ])
</x-dynamic-component>
