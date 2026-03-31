<?php

namespace App\Filament\Resources\Insumos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InsumoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome')
                    ->label('Nome')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('unit')
                    ->label('Unidade de Medida')
                    ->required(),
                TextInput::make('preco_custo')
                    ->label('Preço de Custo')
                    ->required()
                    ->numeric(),
                TextInput::make('estoque')
                    ->label('Estoque')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
