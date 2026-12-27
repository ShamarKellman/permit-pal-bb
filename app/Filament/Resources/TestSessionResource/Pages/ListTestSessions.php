<?php

declare(strict_types=1);

namespace App\Filament\Resources\TestSessionResource\Pages;

use App\Filament\Resources\TestSessionResource;
use Filament\Resources\Pages\ListRecords;
use Override;

class ListTestSessions extends ListRecords
{
    #[Override]
    protected static string $resource = TestSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
