<?php

namespace MaximTsatsura\FilamentCadBlueprint\Forms\Components;

use Filament\Forms\Components\Field;
use MaximTsatsura\FilamentCadBlueprint\Concerns\HasCadViewer;

class CadViewerField extends Field
{
    use HasCadViewer;

    protected string $view = 'filament-cad-blueprint::forms.components.cad-viewer-field';
}
