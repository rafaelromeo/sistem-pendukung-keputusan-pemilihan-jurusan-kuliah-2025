<?php

namespace App\Filament\Admin\Resources\RecommendationLogResource\Pages;

use App\Filament\Admin\Resources\RecommendationLogResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecommendationLog extends EditRecord
{
    protected static string $resource = RecommendationLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
