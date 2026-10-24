<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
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
}
