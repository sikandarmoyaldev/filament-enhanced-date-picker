<?php

namespace SikandarMoyalDev\FilamentEnhancedDatePicker\Commands;

use Illuminate\Console\Command;

class FilamentEnhancedDatePickerCommand extends Command
{
    public $signature = 'filament-enhanced-date-picker';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
