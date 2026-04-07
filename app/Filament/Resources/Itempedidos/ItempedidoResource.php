<?php

namespace App\Filament\Resources\Itempedidos;

use App\Filament\Resources\Itempedidos\Pages\CreateItempedido;
use App\Filament\Resources\Itempedidos\Pages\EditItempedido;
use App\Filament\Resources\Itempedidos\Pages\ListItempedidos;
use App\Filament\Resources\Itempedidos\Pages\ViewItempedido;
use App\Filament\Resources\Itempedidos\Schemas\ItempedidoForm;
use App\Filament\Resources\Itempedidos\Schemas\ItempedidoInfolist;
use App\Filament\Resources\Itempedidos\Tables\ItempedidosTable;
use App\Models\Itempedido;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ItempedidoResource extends Resource
{
    protected static ?string $model = Itempedido::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

        protected static ?string $navigationLabel = 'items pedidos';

    protected static ?string $modelLabel = 'criar item pedido';

    protected static ?string $pluralModelLabel = 'Items do Pedido';

    protected static string|UnitEnum|null $navigationGroup = 'Vendas';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'itempedido';

    public static function form(Schema $schema): Schema
    {
        return ItempedidoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ItempedidoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ItempedidosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListItempedidos::route('/'),
            'create' => CreateItempedido::route('/create'),
            'view' => ViewItempedido::route('/{record}'),
            'edit' => EditItempedido::route('/{record}/edit'),
        ];
    }
}
