<?php

namespace App\Filament\Resources\Estoques\Schemas;

use App\Models\Estoque;
use App\Models\Produto;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EstoqueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('produtos_id')
                    ->label('Produto')
                    ->relationship('produto', 'nome')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('quantidade')
                    ->label('Quantidade')
                    ->required()
                    ->numeric(),
                TextInput::make('preco_unitario')
                    ->label('Preço Unitário')
                    ->required()
                    ->numeric()
                    ->step(0.01),
            ]);
    }
}
