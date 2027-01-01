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
