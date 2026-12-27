<?php

declare(strict_types=1);

namespace App\Filament\Resources\QuestionReportResource\Pages;

use App\Filament\Resources\QuestionReportResource;
use Filament\Resources\Pages\ViewRecord;
use Override;

class ViewQuestionReport extends ViewRecord
{
    #[Override]
    protected static string $resource = QuestionReportResource::class;
}
