<?php

namespace App\Filament\Resources\Itempedidos\Pages;

use App\Filament\Resources\Itempedidos\ItempedidoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditItempedido extends EditRecord
{
    protected static string $resource = ItempedidoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
