<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Http\Requests\PaymentRequest;
use App\Models\Candidate;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('finance.view.all') || $request->user()->can('finance.manage'), 403);

        $invoices = Invoice::with('candidate:id,uid,first_name,last_name')
            ->when(in_array($request->input('status'), Invoice::STATUSES, true), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('id')->paginate(20)->withQueryString();

        return view('finance.invoices.index', compact('invoices'));
    }

    public function create(Request $request): View
    {
        $this->authorize('finance.manage');

        return view('finance.invoices.create', [
            'students' => Candidate::orderBy('first_name')->limit(1000)->get(['id', 'uid', 'first_name', 'last_name']),
            'selectedStudent' => $request->integer('candidate') ?: null,
        ]);
    }

    public function store(InvoiceRequest $request, InvoiceService $service): RedirectResponse
    {
        $data = $request->validated();
        $invoice = $service->create(Candidate::findOrFail($data['candidate_id']), $data['items'], $data['issue_date'], $data['due_date'] ?? null, $data['currency'], $data['notes'] ?? null, $request->user());

        return redirect()->route('finance.invoices.show', $invoice)->with('status', "Invoice {$invoice->number} created.");
    }

    public function show(Request $request, Invoice $invoice): View
    {
        abort_unless($request->user()->can('finance.view.all') || $request->user()->can('finance.manage'), 403);

        return view('finance.invoices.show', ['invoice' => $invoice->load(['candidate', 'items', 'payments'])]);
    }

    public function recordPayment(PaymentRequest $request, Invoice $invoice, InvoiceService $service): RedirectResponse
    {
        $data = $request->validated();

        try {
            $service->recordPayment($invoice, (float) $data['amount'], $data['paid_on'], $data['method'], $data['reference'] ?? null, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['amount' => $e->getMessage()])->withInput();
        }

        return back()->with('status', 'Payment recorded.');
    }

    public function void(Request $request, Invoice $invoice): RedirectResponse
    {
        $this->authorize('finance.manage');
        abort_if((float) $invoice->paid_total > 0, 422, 'An invoice with payments cannot be voided.');

        $invoice->update(['status' => 'void']);

        return back()->with('status', 'Invoice voided.');
    }

    /** Staff with finance access, or the student the invoice belongs to. */
    public function pdf(Request $request, Invoice $invoice): Response
    {
        $user = $request->user();
        $allowed = $user->can('finance.view.all') || $user->can('finance.manage') || ($user->isStudent() && $user->candidate_id === $invoice->candidate_id);
        abort_unless($allowed, 403);

        $invoice->load(['candidate', 'items', 'payments']);

        return Pdf::loadView('finance.invoices.pdf', compact('invoice'))->download($invoice->number.'.pdf');
    }
}
