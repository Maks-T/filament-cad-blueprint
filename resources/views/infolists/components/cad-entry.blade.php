@php
    $drawing = $getState();
@endphp

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    {{-- The key changes with the drawing, so Livewire mounts a new viewer for it. --}}
    <div wire:key="cad-{{ $getStatePath() }}-{{ md5(json_encode($drawing)) }}">
        @include('filament-cad-blueprint::viewer', [
            'height' => $getHeight(),
            'state' => $drawing,
            'options' => $getViewerOptions(),
        ])
    </div>
</x-dynamic-component>
