<?php

namespace MaximTsatsura\FilamentCadBlueprint\Concerns;

use Closure;
use InvalidArgumentException;

trait HasCadViewer
{
    /** @var bool | string | array<string> | Closure | null */
    protected bool | string | array | Closure | null $toolbar = null;
    protected string | Closure | null $theme = null;
    /** @var string | array<int | string, mixed> | Closure | null */
    protected string | array | Closure | null $plotStyle = null;
    protected string | Closure | null $height = null;
    protected string | Closure | null $paperColor = null;
    protected int | Closure $fitMargin = 16;

    /**
     * `true` or `'full'`: every button; `'basic'`: fit, zoom, SVG, DXF; `false`: none; or a list of
     * `sheets`, `fit`, `zoom`, `measure`, `layers`, `theme`, `svg`, `dxf`.
     *
     * @param  bool | string | array<string> | Closure | null  $toolbar
     */
    public function toolbar(bool | string | array | Closure | null $toolbar = true): static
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

    /** `auto` follows the Filament panel, `light` and `dark` are fixed. */
    public function theme(string | Closure | null $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    /**
     * Colors used on the light screen and in the saved SVG: `dark-colors`, `monochrome`, an absolute path to an AutoCAD
     * `.ctb` file or rules such as `[2 => '#7d6900', '*' => '#000000']`.
     *
     * @param  string | array<int | string, mixed> | Closure | null  $style
     */
    public function plotStyle(string | array | Closure | null $style): static
    {
        $this->plotStyle = $style;

        return $this;
    }

    public function hasToolbar(): bool
    {
        return $this->getToolbar() !== 'none';
    }

    public function getToolbar(): string
    {
        $toolbar = $this->evaluate($this->toolbar) ?? config('cad-blueprint.toolbar', true);

        if (is_array($toolbar)) {
            $toolbar = implode(' ', $toolbar);
        }

        return match ($toolbar) {
            true => 'full',
            false, '' => 'none',
            default => (string) $toolbar,
        };
    }

    public function getTheme(): string
    {
        $theme = $this->evaluate($this->theme) ?? config('cad-blueprint.theme', 'auto');

        if (! in_array($theme, ['auto', 'light', 'dark'], true)) {
            throw new InvalidArgumentException("The CAD viewer theme must be \"auto\", \"light\" or \"dark\", got \"{$theme}\".");
        }

        return $theme;
    }

    /** @return string | array<int | string, mixed> | null */
    public function getPlotStyle(): string | array | null
    {
        $style = $this->evaluate($this->plotStyle) ?? config('cad-blueprint.plot_style');

        if (! is_string($style) || ! str_ends_with(strtolower($style), '.ctb')) {
            return $style ?: null;
        }

        if (! is_file($style) || ! is_readable($style)) {
            throw new InvalidArgumentException("The plot style file \"{$style}\" cannot be read.");
        }

        return ['ctb' => base64_encode((string) file_get_contents($style))];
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
            'name' => $this->getName(),
            'toolbar' => $this->getToolbar(),
            'theme' => $this->getTheme(),
            'plotStyle' => $this->getPlotStyle(),
            'locale' => str_replace('_', '-', app()->getLocale()),
            'paper' => $this->getPaperColor(),
            'fitMargin' => $this->getFitMargin(),
            'messages' => [
                'empty' => __('filament-cad-blueprint::viewer.empty'),
                'error' => __('filament-cad-blueprint::viewer.error'),
            ],
        ];
    }
}
