<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Settlement;
use App\Services\MonthlyReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(Request $request, House $house, MonthlyReport $report): View
    {
        $this->authorize('downloadReport', $house);

        return view('reports.index', $report->build($house, $this->selectedMonth($request)));
    }

    public function monthly(Request $request, House $house, MonthlyReport $report): Response
    {
        $this->authorize('downloadReport', $house);

        $month = $this->selectedMonth($request);
        $data = $report->build($house, $month);
        $data['printedBy'] = $request->user()->name;

        return Pdf::loadView('pdf.monthly', $data)
            ->setPaper('a4', 'portrait')
            ->download('laporan-'.Str::slug($house->name).'-'.$month->format('Y-m').'.pdf');
    }

    public function receipt(Settlement $settlement): Response
    {
        $this->authorize('receipt', $settlement);

        $settlement->load(['fromUser', 'toUser', 'house']);

        return Pdf::loadView('pdf.receipt', ['settlement' => $settlement])
            ->setPaper('a5', 'landscape')
            ->download('kuitansi-'.$settlement->receiptNumber().'.pdf');
    }
}
