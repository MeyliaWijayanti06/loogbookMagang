<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Barryvdh\DomPDF\Facade\Pdf;

class LogbookPrintController extends Controller
{
    public function print(Logbook $logbook)
    {
        $pdf = Pdf::loadView('logbook.pdf', compact('logbook'));
        return $pdf->download('logbook-' . $logbook->uuid . '.pdf');
    }

    public function printAll()
    {
        $logbooks = \App\Models\Logbook::all();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('logbook.pdf-list', compact('logbooks'))->setPaper('a4', 'landscape');
        return $pdf->download('logbook-list.pdf');
    }
}
