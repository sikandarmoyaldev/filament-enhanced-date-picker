<?php

namespace SikandarMoyalDev\FilamentEnhancedDatePicker\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SikandarMoyalDev\FilamentEnhancedDatePicker\FilamentEnhancedDatePicker
 */
class FilamentEnhancedDatePicker extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SikandarMoyalDev\FilamentEnhancedDatePicker\FilamentEnhancedDatePicker::class;
    }
}
