<?php

namespace App\Filament\Resources\Cliente\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome')
                    ->label('Nome')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('telefone')
                    ->label('Telefone')
                    ->required(),
                TextInput::make('documento')
                    ->label('Documento')
                    ->required(),
            ]);
    }
}
