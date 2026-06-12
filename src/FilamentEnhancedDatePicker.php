<?php

namespace SikandarMoyalDev\FilamentEnhancedDatePicker;

use Filament\Forms\Components\DatePicker;

class EnhancedDatePicker extends DatePicker
{
    protected string $view = 'filament-enhanced-date-picker::enhanced-date-picker';

    public static function make(string $name): static
    {
        return parent::make($name)
            ->native(false)
            ->displayFormat('d/m/Y')
            ->format('Y-m-d')
            // ✅ Inject shadcn/ui style dropdowns via Flatpickr config
            ->extraAttributes([
                'x-data' => '{
                    fpConfig: {
                        dateFormat: "Y-m-d",
                        altInput: true,
                        altFormat: "d/m/Y",
                        monthSelectorType: "dropdown",
                        yearSelectorType: "dropdown",
                        clickOpens: true,
                        allowInput: true,
                        onReady: function(selectedDates, dateStr, instance) {
                            // Force re-render to apply dropdown styles correctly
                            instance.redraw();
                        }
                    }
                }',
                'x-init' => '$nextTick(() => {
                    if ($refs.picker && !window.fpInitialized) {
                        window.fpInitialized = true;
                        flatpickr($refs.picker, fpConfig);
                    }
                })',
                'x-ref' => 'picker',
            ]);
    }
}
