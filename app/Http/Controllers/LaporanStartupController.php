<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanStartupController extends Controller
{
    public function cetak()
    {
        $startups = Startup::orderBy('nama')->get();

        $pdf = Pdf::loadView('admin.startups.laporan', compact('startups'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-startup.pdf');
    }
}