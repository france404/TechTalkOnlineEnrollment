<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminReport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private AdminReport $reports) {}

    public function index(Request $request): View
    {
        [$type, $from, $to] = $this->period($request);

        return view('admin.reports', [
            'type' => $type,
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'summary' => $this->reports->rows($type, $from, $to),
        ]);
    }

    /**
     * Export the selected report as CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        [$type, $from, $to] = $this->period($request);
        [$headers, $rows] = $this->reports->rows($type, $from, $to);

        return response()->streamDownload(function () use ($headers, $rows): void {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so spreadsheet apps auto-detect the encoding.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, $headers);

            foreach ($rows as $row) {
                fputcsv($out, $row);
            }

            fclose($out);
        }, "techtalk-{$type}-report-".now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * @return array{0: string, 1: Carbon, 2: Carbon}
     */
    private function period(Request $request): array
    {
        $type = $request->query('type', 'applicants');
        $from = $request->query('from');
        $to = $request->query('to');

        return [
            is_string($type) && $type !== '' ? $type : 'applicants',
            is_string($from) && $from !== '' ? Carbon::parse($from) : now()->startOfYear(),
            is_string($to) && $to !== '' ? Carbon::parse($to) : now(),
        ];
    }
}
