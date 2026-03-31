<?php

namespace App\Filament\Resources\Fornecedor\Pages;

use App\Filament\Resources\Fornecedor\FornecedorResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFornecedor extends ViewRecord
{
    protected static string $resource = FornecedorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
