<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PortalInvoiceController extends Controller
{
    public function __invoke(Request $request): View
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404);

        return view('portal.invoices', [
            'invoices' => Invoice::where('candidate_id', $candidate->id)->where('status', '!=', 'void')->latest('issue_date')->get(),
        ]);
    }

    /** A student's own invoice only. Another student's invoice id gets a 404, not a 403. */
    public function pdf(Request $request, Invoice $invoice): Response
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404);

        $invoice = Invoice::where('candidate_id', $candidate->id)
            ->where('status', '!=', 'void')
            ->with(['candidate', 'items', 'payments'])
            ->findOrFail($invoice->id);

        return Pdf::loadView('finance.invoices.pdf', compact('invoice'))->download($invoice->number.'.pdf');
    }
}
