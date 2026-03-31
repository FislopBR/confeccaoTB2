<?php

namespace App\Filament\Resources\Itempedidos\Pages;

use App\Filament\Resources\Itempedidos\ItempedidoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListItempedidos extends ListRecords
{
    protected static string $resource = ItempedidoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modalWidth('lg')->modalHeading('Criar')->modalSubheading('Aberto em modal'),
        ];
    }
}
