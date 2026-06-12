<?php

namespace SikandarMoyalDev\FilamentEnhancedDatePicker;

use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentEnhancedDatePickerServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-enhanced-date-picker';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasViews();
    }

    public function packageBooted(): void
    {
        // Register the compiled Flatpickr Alpine component
        FilamentAsset::register([
            Js::make('enhanced-date-picker', __DIR__ . '/../resources/dist/enhanced-date-picker.js')
                ->loadedOnRequest(), // Only loads when the field is actually used
        ], 'sikandarmoyaldev/filament-enhanced-date-picker');
    }
}
