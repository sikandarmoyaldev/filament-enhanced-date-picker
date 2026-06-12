<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use SikandarMoyalDev\FilamentEnhancedDatePicker\EnhancedDatePicker;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                // ✅ Replaced DateTimePicker with Shadcn-style EnhancedDatePicker
                EnhancedDatePicker::make('email_verified_at')
                    ->label('Email Verified At')
                    ->placeholder('Pick verification date')
                    ->yearDropdown()
                    ->monthDropdown()
                    ->columnSpanFull(),

                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required(fn(string $context): bool => $context === 'create')
                    ->minLength(8)
                    ->same('passwordConfirmation'),

                TextInput::make('passwordConfirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->revealable()
                    ->required(fn(string $context): bool => $context === 'create')
                    ->dehydrated(false),
            ]);
    }
}
