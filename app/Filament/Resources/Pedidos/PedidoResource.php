<?php

namespace App\Filament\Resources\Pedidos;

use App\Filament\Resources\Pedidos\Pages\CreatePedido;
use App\Filament\Resources\Pedidos\Pages\EditPedido;
use App\Filament\Resources\Pedidos\Pages\ListPedidos;
use App\Filament\Resources\Pedidos\Pages\ViewPedido;
use App\Filament\Resources\Pedidos\Schemas\PedidoForm;
use App\Filament\Resources\Pedidos\Schemas\PedidoInfolist;
use App\Filament\Resources\Pedidos\Tables\PedidosTable;
use App\Models\Pedido;
use BackedEnum;
use UnitEnum;
use Dom\Text;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;

class PedidoResource extends Resource
{
    protected static ?string $model = Pedido::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

        protected static ?string $navigationLabel = 'pedidos';

    protected static ?string $modelLabel = 'criar pedido';

    protected static ?string $pluralModelLabel = 'Pedidos';

    protected static string|UnitEnum|null $navigationGroup = 'Vendas';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'pedido';

    public static function form(Schema $schema): Schema
    {
        // return PedidoForm::configure($schema);
        return $schema
            ->schema([
                Select::make('cliente_id')
                ->relationship('cliente', 'nome')
                ->searchable()
                ->preload()
                ->required()
                ->label('Selecionar o Cliente'),

                Select::make('status')
                ->options([
                    'pendente' => 'Pendente',
                    'em produçaõ' => 'Em Produção',
                    'concluido' => 'Concluído',
                ])
                ->default('pendente')
                ->required(),

                TextInput::make('valor_total')
                ->numeric()
                ->readOnly()
                ->label('Valor Total')
                ->prefix('R$'),

                Repeater::make('items')
                ->relationship('items')
                ->schema([
                    Select::make('produto_id')
                    ->relationship('produto', 'nome')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Produto')
                    ->columnSpan(2),

                    TextInput::make('quantidade')
                    ->numeric()
                    ->default(1)
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Get $get, Set $set) => self::CalculaTotal($get, $set))
                    ->columnSpan(2),

                    TextInput::make('preco_unitario')
                    ->numeric()
                    ->prefix('R$'),
                ])
                ->columnSpan(4)
                ->columnSpanFull()
                ->label('Produtos do Pedido')
                ->afterStateUpdated(fn (Get $get, Set $set) => self::CalculaTotal($get, $set))
,
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PedidoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        // return PedidosTable::configure($table);
        return $table
            ->columns([
                TextColumn::make('cliente.nome')->label('Cliente')->searchable()->sortable(),

                TextColumn::make('status')
                ->badge()
                ->color(fn(string $state): string => match ($state) {
                    'pendente' => 'warning',
                    'em produçaõ' => 'info',
                    'concluido' => 'success',

                    default => 'gray',
                }),

                TextColumn::make('valor_total')->label('Valor Total')->money('BRL', true)->sortable(),

                TextColumn::make('created_at')->label('Data de Pedido')->dateTime('d/m/Y H:i')->sortable(),

            ]);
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
            'index' => ListPedidos::route('/'),
            'create' => CreatePedido::route('/create'),
            'view' => ViewPedido::route('/{record}'),
            'edit' => EditPedido::route('/{record}/edit'),
        ];
    }

    public static function CalculaTotal(Get $get, Set $set): void
    {
        $items = $get('items') ?? [];
        $total = 0;

        foreach ($items as $item){
            $quantidade = (float) ($item['quantidade'] ?? 0);
            $precoUnitario = (float) ($item['preco_unitario'] ?? 0);
            $total += $quantidade * $precoUnitario;
        
        }

        $set('valor_total', number_format($total, 2, ',', '.'));

    }

}
