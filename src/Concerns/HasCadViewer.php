<?php

namespace MaximTsatsura\FilamentCadBlueprint\Concerns;

use Closure;

trait HasCadViewer
{
    protected bool | Closure | null $toolbar = null;
    protected string | Closure | null $height = null;
    protected string | Closure | null $paperColor = null;
    protected int | Closure $fitMargin = 16;

    public function toolbar(bool | Closure | null $toolbar = true): static
    {
        $this->toolbar = $toolbar;

        return $this;
    }

    public function height(string | Closure | null $height): static
    {
        $this->height = $height;

        return $this;
    }

    public function paperColor(string | Closure | null $color): static
    {
        $this->paperColor = $color;

        return $this;
    }

    public function fitMargin(int | Closure $margin): static
    {
        $this->fitMargin = $margin;

        return $this;
    }

    public function hasToolbar(): bool
    {
        return (bool) ($this->evaluate($this->toolbar) ?? config('cad-blueprint.toolbar', true));
    }

    public function getHeight(): string
    {
        return $this->evaluate($this->height) ?? config('cad-blueprint.default_height', '500px');
    }

    public function getPaperColor(): string
    {
        return $this->evaluate($this->paperColor) ?? config('cad-blueprint.paper_color', '#ffffff');
    }

    public function getFitMargin(): int
    {
        return (int) $this->evaluate($this->fitMargin);
    }

    /** @return array<string, mixed> */
    public function getViewerOptions(): array
    {
        return [
            'toolbar' => $this->hasToolbar(),
            'paper' => $this->getPaperColor(),
            'fitMargin' => $this->getFitMargin(),
            'messages' => [
                'empty' => __('filament-cad-blueprint::viewer.empty'),
                'error' => __('filament-cad-blueprint::viewer.error'),
            ],
        ];
    }
}
