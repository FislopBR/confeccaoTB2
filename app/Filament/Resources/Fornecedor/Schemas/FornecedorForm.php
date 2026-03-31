<?php

namespace App\Filament\Resources\Fornecedor\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FornecedorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome')
                    ->label('Nome Completo')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('telefone')
                    ->label('Telefone')
                    ->required(),
                TextInput::make('endereco')
                    ->label('Endereço')
                    ->required(),
            ]);
    }
}
