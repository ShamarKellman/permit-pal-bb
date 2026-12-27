<?php

declare(strict_types=1);

namespace App\Filament\Resources\QuestionReportResource\Pages;

use App\Filament\Resources\QuestionReportResource;
use Filament\Resources\Pages\ListRecords;
use Override;

class ListQuestionReports extends ListRecords
{
    #[Override]
    protected static string $resource = QuestionReportResource::class;
}
