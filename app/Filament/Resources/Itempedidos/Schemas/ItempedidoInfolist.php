<?php

namespace App\Filament\Resources\Itempedidos\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ItempedidoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('pedido.id')
                    ->label('Pedido')
                    ->numeric(),
                TextEntry::make('produto.nome')
                    ->label('Produto'),
                TextEntry::make('quantidade')
                    ->label('Quantidade')
                    ->numeric(),
                TextEntry::make('preco_unitario')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
