<?php

namespace MaximTsatsura\FilamentCadBlueprint\Tests;

use Filament\Support\SupportServiceProvider;
use Livewire\LivewireServiceProvider;
use MaximTsatsura\FilamentCadBlueprint\CadBlueprintServiceProvider;
use MaximTsatsura\FilamentCadBlueprint\Forms\Components\CadViewerField;
use MaximTsatsura\FilamentCadBlueprint\Infolists\Components\CadEntry;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ComponentTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [LivewireServiceProvider::class, SupportServiceProvider::class, CadBlueprintServiceProvider::class];
    }

    /** @return array<string, array{class-string}> */
    public static function components(): array
    {
        return ['field' => [CadViewerField::class], 'entry' => [CadEntry::class]];
    }

    #[DataProvider('components')]
    public function test_options_accept_closures(string $class): void
    {
        $component = $class::make('drawing')
            ->height(fn (): string => '750px')
            ->toolbar(fn (): bool => false)
            ->paperColor(fn (): string => '#eeeeee')
            ->fitMargin(fn (): int => 24);

        $this->assertSame('750px', $component->getHeight());
        $this->assertFalse($component->hasToolbar());
        $this->assertSame('#eeeeee', $component->getPaperColor());
        $this->assertSame(24, $component->getFitMargin());
    }

    #[DataProvider('components')]
    public function test_defaults_come_from_config(string $class): void
    {
        config(['cad-blueprint' => ['default_height' => '320px', 'toolbar' => false, 'paper_color' => '#000000']]);
        $component = $class::make('drawing');

        $this->assertSame('320px', $component->getHeight());
        $this->assertFalse($component->hasToolbar());
        $this->assertSame('#000000', $component->getPaperColor());
        $this->assertTrue($class::make('drawing')->toolbar()->hasToolbar());
    }

    /** @return array<string, array{mixed, string}> */
    public static function toolbars(): array
    {
        return [
            'true' => [true, 'full'],
            'false' => [false, 'none'],
            'basic' => ['basic', 'basic'],
            'list' => [['fit', 'measure'], 'fit measure'],
            'empty list' => [[], 'none'],
        ];
    }

    #[DataProvider('toolbars')]
    public function test_toolbar_accepts_presets_and_lists(mixed $value, string $expected): void
    {
        $entry = CadEntry::make('drawing')->toolbar($value);

        $this->assertSame($expected, $entry->getToolbar());
        $this->assertSame($expected !== 'none', $entry->hasToolbar());
    }

    #[DataProvider('components')]
    public function test_theme_and_plot_style(string $class): void
    {
        $this->assertSame('auto', $class::make('drawing')->getTheme());
        $this->assertNull($class::make('drawing')->getPlotStyle());

        config(['cad-blueprint' => ['theme' => 'dark', 'plot_style' => 'monochrome']]);
        $this->assertSame('dark', $class::make('drawing')->getTheme());
        $this->assertSame('monochrome', $class::make('drawing')->getPlotStyle());

        $component = $class::make('drawing')->theme(fn (): string => 'light')->plotStyle(fn (): array => [2 => '#7d6900']);
        $this->assertSame('light', $component->getTheme());
        $this->assertSame([2 => '#7d6900'], $component->getPlotStyle());
    }

    public function test_config_published_by_an_older_version_still_works(): void
    {
        config(['cad-blueprint' => ['default_height' => '500px', 'toolbar' => true, 'paper_color' => '#ffffff']]);
        $options = CadEntry::make('drawing')->getViewerOptions();

        $this->assertSame('full', $options['toolbar']);
        $this->assertSame('auto', $options['theme']);
        $this->assertNull($options['plotStyle']);
    }

    public function test_plot_style_file_is_sent_to_the_browser(): void
    {
        $path = sys_get_temp_dir() . '/' . uniqid('cad', true) . '.CTB';
        file_put_contents($path, "PIAFILEVERSION_2.0\0");

        try {
            $this->assertSame(['ctb' => base64_encode("PIAFILEVERSION_2.0\0")], CadEntry::make('drawing')->plotStyle($path)->getPlotStyle());
        } finally {
            unlink($path);
        }

        $this->expectException(\InvalidArgumentException::class);
        CadEntry::make('drawing')->plotStyle($path)->getPlotStyle();
    }

    public function test_unknown_theme_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CadEntry::make('drawing')->theme('blue')->getTheme();
    }

    public function test_locale_is_passed_to_the_viewer(): void
    {
        $this->app->setLocale('ru_RU');

        $this->assertSame('ru-RU', CadEntry::make('drawing')->getViewerOptions()['locale']);
    }

    public function test_messages_are_translated(): void
    {
        $this->app->setLocale('ru');

        $this->assertSame('Чертежа пока нет', CadEntry::make('drawing')->getViewerOptions()['messages']['empty']);
    }

    public function test_bundle_runs_in_a_browser(): void
    {
        $bundle = file_get_contents(__DIR__ . '/../resources/dist/cad-viewer.js');

        $this->assertDoesNotMatchRegularExpression('/\bimport\s*[\w{*][^;]{0,200}?from\s*"(module|node:|worker_threads)/', $bundle);
    }
}
