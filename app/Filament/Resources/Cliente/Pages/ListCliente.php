<?php

namespace App\Filament\Resources\Cliente\Pages;

use App\Filament\Resources\Cliente\ClienteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCliente extends ListRecords
{
    protected static string $resource = ClienteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modalWidth('lg')->modalHeading('Criar')->modalSubheading('Aberto em modal'),
        ];
    }
}
