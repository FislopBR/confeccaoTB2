<?php

namespace App\Filament\Resources\Itempedidos\Pages;

use App\Filament\Resources\Itempedidos\ItempedidoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewItempedido extends ViewRecord
{
    protected static string $resource = ItempedidoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
