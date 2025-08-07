<?php

namespace App\Filament\Admin\Resources\RecommendationLogResource\Pages;

use App\Filament\Admin\Resources\RecommendationLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecommendationLogs extends ListRecords
{
    protected static string $resource = RecommendationLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
