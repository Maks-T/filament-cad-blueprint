<?php

namespace MaximTsatsura\FilamentCadBlueprint\Infolists\Components;

use Filament\Infolists\Components\Entry;
use MaximTsatsura\FilamentCadBlueprint\Concerns\HasCadViewer;

class CadEntry extends Entry
{
    use HasCadViewer;

    protected string $view = 'filament-cad-blueprint::infolists.components.cad-entry';
}
