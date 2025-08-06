<?php

namespace App\Filament\Resources\AnalyticsSummaryResource\Pages;

use App\Filament\Resources\AnalyticsSummaryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnalyticsSummary extends EditRecord
{
    protected static string $resource = AnalyticsSummaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
