<?php

namespace SikandarMoyalDev\FilamentEnhancedDatePicker;

use Filament\Forms\Components\Concerns\HasAffixes;
use Filament\Forms\Components\Concerns\HasPlaceholder;
use Filament\Forms\Components\Field;

class EnhancedDatePicker extends Field
{
    use HasAffixes;
    use HasPlaceholder;

    protected string $view = 'filament-enhanced-date-picker::enhanced-date-picker';

    protected bool $yearDropdown = true;
    protected bool $monthDropdown = true;
    protected string $displayFormat = 'd/m/Y';
    protected string $storageFormat = 'Y-m-d';

    public static function make(?string $name = null): static
    {
        return parent::make($name);
    }

    public function yearDropdown(bool $condition = true): static
    {
        $this->yearDropdown = $condition;
        return $this;
    }

    public function getYearDropdown(): bool
    {
        return $this->yearDropdown;
    }

    public function monthDropdown(bool $condition = true): static
    {
        $this->monthDropdown = $condition;
        return $this;
    }

    public function getMonthDropdown(): bool
    {
        return $this->monthDropdown;
    }

    public function displayFormat(string $format): static
    {
        $this->displayFormat = $format;
        return $this;
    }

    public function getDisplayFormat(): string
    {
        return $this->displayFormat;
    }

    public function storageFormat(string $format): static
    {
        $this->storageFormat = $format;
        return $this;
    }

    public function getStorageFormat(): string
    {
        return $this->storageFormat;
    }
}
