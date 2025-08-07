<?php

namespace App\Filament\Admin\Resources\CriteriaResource\Pages;

use App\Filament\Admin\Resources\CriteriaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCriteria extends EditRecord
{
    protected static string $resource = CriteriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
