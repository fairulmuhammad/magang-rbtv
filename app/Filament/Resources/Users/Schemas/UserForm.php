<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label(__('email_address'))
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->confirmed()
                    ->rule(Password::min(8)->mixedCase()->numbers()),
                TextInput::make('password_confirmation')
                    ->password()
                    ->revealable()
                    ->label(__('confirm_password'))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(false),
                Select::make('role')
                    ->options(['admin' => __('admin'), 'editor' => __('editor'), 'writer' => __('writer')])
                    ->default('writer')
                    ->required(),
                Select::make('locale')
                    ->label(__('language'))
                    ->options(['en' => __('english'), 'id' => __('indonesian')])
                    ->default('en')
                    ->required(),
            ]);
    }
}
