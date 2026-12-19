<?php

use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use LaraZeus\Core\CoreServiceProvider;

use function Pest\Laravel\artisan;

it('registers the zeus configuration with expected defaults', function () {
    expect(CoreServiceProvider::$name)->toBe('zeus')
        ->and(config('zeus.theme'))->toBe('zeus')
        ->and(config('zeus.layout'))->toBe('zeus::components.app')
        ->and(config('zeus.site_color'))->toBe('#F5F5F4')
        ->and(config('zeus.header_menu'))->toBe('main-header-menu');
});

it('registers the zeus views namespace', function () {
    expect(View::exists('zeus::components.app'))->toBeTrue();
});

it('registers the @zeus blade directive', function () {
    $rendered = Blade::render('@zeus');

    expect($rendered)
        ->toContain('Lara&nbsp;')
        ->toContain('Z')
        ->toContain('eus');
});

it('registers filament css and js assets for lara-zeus', function () {
    $styles = FilamentAsset::getStyles(['lara-zeus']);
    $scripts = FilamentAsset::getScripts(['lara-zeus']);

    expect($styles)->toHaveCount(1)
        ->and($styles[0])->toBeInstanceOf(Css::class)
        ->and($styles[0]->getId())->toBe('filament-lara-zeus')
        ->and($scripts)->toHaveCount(1)
        ->and($scripts[0])->toBeInstanceOf(Js::class)
        ->and($scripts[0]->getId())->toBe('filament-lara-zeus');
});

it('falls back to the default zeus theme path when the custom theme folder does not exist', function () {
    config()->set('zeus.theme', 'non-existent-theme');

    CoreServiceProvider::setThemePath('sky');

    /** @var string $boundTheme */
    $boundTheme = App::make('skyTheme');

    expect($boundTheme)->toBe('zeus::themes.zeus.sky')
        ->and(View::shared('skyTheme'))->toBe('zeus::themes.zeus.sky');
});

it('uses the configured custom theme path when the custom theme folder exists', function () {
    config()->set('zeus.theme', 'custom-test');
    $themeDir = resource_path('views/vendor/zeus/themes/custom-test/bolt');

    File::ensureDirectoryExists($themeDir);

    try {
        CoreServiceProvider::setThemePath('bolt');

        /** @var string $boundTheme */
        $boundTheme = App::make('boltTheme');

        expect($boundTheme)->toBe('zeus::themes.custom-test.bolt')
            ->and(View::shared('boltTheme'))->toBe('zeus::themes.custom-test.bolt');
    } finally {
        File::deleteDirectory(resource_path('views/vendor/zeus/themes/custom-test'));
    }
});

it('adds installed zeus packages to the artisan about command', function () {
    artisan('about')
        ->expectsOutputToContain('Zeus')
        ->assertSuccessful();
});
