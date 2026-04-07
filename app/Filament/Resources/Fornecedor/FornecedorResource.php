<?php

namespace App\Filament\Resources\Fornecedor;

use App\Filament\Resources\Fornecedor\Pages\CreateFornecedor;
use App\Filament\Resources\Fornecedor\Pages\EditFornecedor;
use App\Filament\Resources\Fornecedor\Pages\ListFornecedor;
use App\Filament\Resources\Fornecedor\Pages\ViewFornecedor;
use App\Filament\Resources\Fornecedor\Schemas\FornecedorForm;
use App\Filament\Resources\Fornecedor\Schemas\FornecedorInfolist;
use App\Filament\Resources\Fornecedor\Tables\FornecedorTable;
use App\Models\Fornecedor;
use BackedEnum;
use UnitEnum;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\RawJs;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FornecedorResource extends Resource
{
    protected static ?string $model = Fornecedor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

        protected static ?string $navigationLabel = 'Fornecedores';

    protected static ?string $modelLabel = 'criar fornecedor';

    protected static ?string $pluralModelLabel = 'Fornecedores';

    protected static string|UnitEnum|null $navigationGroup = 'Cadastros';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'Fornecedor';

    public static function form(Schema $schema): Schema
    {
        // return FornecedorForm::configure($schema);
        return $schema
        ->schema([
            TextInput::make('nome')->required()->label('Nome Completo'),
            TextInput::make('email')->email()->label('E-mail'),
            TextInput::make('telefone')->tel()->label('Telefone/zap')->mask('(99) 99999-9999'),
            TextInput::make('documento')->label('cnpj')->mask(RawJs::make
            (<<<'JS'
            $input.length >14 ? '00.000.000/9999-99' : '999.999.999-99'
        JS)),
        ]);            
    }

    public static function infolist(Schema $schema): Schema
    {
        return FornecedorInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        // return FornecedorsTable::configure($table);
        return $table
            ->columns([
                TextColumn::make('nome')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('telefone'),
                TextColumn::make('documento'),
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
            'index' => ListFornecedor::route('/'),
            'create' => CreateFornecedor::route('/create'),
            'view' => ViewFornecedor::route('/{record}'),
            'edit' => EditFornecedor::route('/{record}/edit'),
        ];
    }
}
