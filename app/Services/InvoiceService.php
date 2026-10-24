<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InvoiceService
{
    public function __construct(private Uid $uid) {}

    /** @param array<int, array{description: string, quantity: float|int|string, unit_price: float|int|string}> $items */
    public function create(Candidate $candidate, array $items, string $issueDate, ?string $dueDate, string $currency, ?string $notes, User $actor): Invoice
    {
        return DB::transaction(function () use ($candidate, $items, $issueDate, $dueDate, $currency, $notes, $actor) {
            $invoice = Invoice::create([
                'number' => $this->uid->next('invoice'),
                'candidate_id' => $candidate->id,
                'issue_date' => $issueDate,
                'due_date' => $dueDate,
                'currency' => $currency,
                'status' => 'sent',
                'notes' => $notes,
                'created_by' => $actor->id,
            ]);

            $total = 0;
            foreach ($items as $item) {
                $amount = round((float) $item['quantity'] * (float) $item['unit_price'], 2);
                $total += $amount;
                $invoice->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'amount' => $amount,
                ]);
            }

            $invoice->update(['total' => round($total, 2)]);

            return $invoice;
        });
    }

    public function recordPayment(Invoice $invoice, float $amount, string $paidOn, string $method, ?string $reference, User $actor): Payment
    {
        if ($invoice->status === 'void') {
            throw new InvalidArgumentException('This invoice is void and cannot take payments.');
        }
        if ($amount <= 0 || $amount > $invoice->balance() + 0.001) {
            throw new InvalidArgumentException('The payment must be more than zero and no more than the balance of '.number_format($invoice->balance(), 2).'.');
        }

        return DB::transaction(function () use ($invoice, $amount, $paidOn, $method, $reference, $actor) {
            $payment = $invoice->payments()->create([
                'amount' => $amount, 'paid_on' => $paidOn, 'method' => $method, 'reference' => $reference, 'recorded_by' => $actor->id,
            ]);

            $paid = round((float) $invoice->paid_total + $amount, 2);
            $invoice->update(['paid_total' => $paid, 'status' => $paid >= (float) $invoice->total ? 'paid' : 'part_paid']);

            return $payment;
        });
    }
}
