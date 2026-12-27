<?php

declare(strict_types=1);

namespace App\Filament\Resources\QuestionResource\Pages;

use App\Filament\Resources\QuestionResource;
use Filament\Resources\Pages\CreateRecord;
use Override;

class CreateQuestion extends CreateRecord
{
    #[Override]
    protected static string $resource = QuestionResource::class;
}
