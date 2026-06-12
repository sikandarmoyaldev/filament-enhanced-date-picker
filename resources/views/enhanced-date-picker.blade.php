<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div class="relative w-full">
        <!--
          We use x-load-js to load our bundled Flatpickr script only when this field renders.
          The Alpine logic is now handled inline via extraAttributes for better control over dropdowns.
        -->
        <input
            type="text"
            {{ $applyStateBindingModifiers('wire:model') }}="{{ $getStatePath() }}"
            {{
                $getExtraInputAttributeBag()
                    ->merge(['placeholder' => $getPlaceholder() ?? 'Pick a date'])
                    ->class([
                        'flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors',
                        'file:border-0 file:bg-transparent file:text-sm file:font-medium',
                        'placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring',
                        'disabled:cursor-not-allowed disabled:opacity-50',
                        'dark:text-white dark:border-gray-700 dark:bg-gray-900'
                    ])
            }}
        />
    </div>
</x-dynamic-component>
