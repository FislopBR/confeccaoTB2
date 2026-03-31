<?php

namespace App\Filament\Resources\Itempedidos\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ItempedidoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('pedido_id')
                    ->label('Pedido')
                    ->relationship('pedido', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => sprintf('Pedido #%d - %s', $record->id, $record->cliente?->nome ?? 'Sem cliente'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('produto_id')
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
                    ->numeric(),
            ]);
    }
}
