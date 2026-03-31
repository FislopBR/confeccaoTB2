<?php

namespace App\Filament\Resources\Cliente\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;

class ClienteTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->modalHeading('Visualizar')->modalWidth('lg'),
                EditAction::make()->modalHeading('Editar')->modalWidth('lg'),
                DeleteAction::make()->modalHeading('Confirmar exclusão')->modalWidth('md'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

