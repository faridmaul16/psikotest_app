<?php

namespace App\Exports;

use App\Models\TestSession;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SessionReportExport implements WithMultipleSheets
{
    public function __construct(private TestSession $session) {}

    public function sheets(): array
    {
        return [
            new Sheets\SessionSummarySheet($this->session),
            new Sheets\CategoryScoresSheet($this->session),
        ];
    }
}
