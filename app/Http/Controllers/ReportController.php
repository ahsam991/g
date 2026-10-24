<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reports): View
    {
        $this->authorize('reports.view');
        $user = $request->user();

        $data = collect($reports->available($user))->map(fn ($title, $key) => ['title' => $title, ...$reports->build($key, $user)]);

        return view('reports.index', ['reports' => $data, 'ownOnly' => ! $user->isAdmin()]);
    }

    public function export(Request $request, ReportService $reports, string $report, string $format): BinaryFileResponse
    {
        $this->authorize('reports.view');
        abort_unless($request->user()->isAdmin() || $request->user()->can('reports.export'), 403);
        abort_unless(in_array($format, ['csv', 'xlsx'], true), 404);

        $data = $reports->build($report, $request->user());

        return Excel::download(new ReportExport($data['headings'], $data['rows']), $report.'-'.now()->format('Y-m-d').'.'.$format,
            $format === 'csv' ? ExcelFormat::CSV : ExcelFormat::XLSX);
    }
}
