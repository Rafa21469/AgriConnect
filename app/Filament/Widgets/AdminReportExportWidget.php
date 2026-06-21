<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class AdminReportExportWidget extends Widget
{
    protected string $view = 'filament.widgets.admin-report-export-widget';

    protected static ?int $sort = -2;

    protected int | string | array $columnSpan = 1;
}
