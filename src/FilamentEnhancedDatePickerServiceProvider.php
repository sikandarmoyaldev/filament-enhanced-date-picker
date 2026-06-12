<?php

namespace SikandarMoyalDev\FilamentEnhancedDatePicker;

use Filament\Support\Assets\AlpineComponent;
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

    public function packageRegistered(): void
    {
        FilamentAsset::register([
            AlpineComponent::make('enhancedDatePicker', __DIR__ . '/../resources/dist/enhanced-date-picker.js'),
        ], 'sikandarmoyaldev/filament-enhanced-date-picker');
    }
}
