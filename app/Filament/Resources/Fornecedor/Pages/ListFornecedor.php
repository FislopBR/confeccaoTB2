<?php

namespace App\Filament\Resources\Fornecedor\Pages;

use App\Filament\Resources\Fornecedor\FornecedorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFornecedor extends ListRecords
{
    protected static string $resource = FornecedorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modalWidth('lg')->modalHeading('Criar')->modalSubheading('Aberto em modal'),
        ];
    }
}
