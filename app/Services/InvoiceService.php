<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InvoiceService
{
    public function __construct(private Uid $uid) {}

    /**
     * @param  array<int, array{description: string, quantity: float|int|string, unit_price: float|int|string}>  $items
     */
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

            $totalMinor = 0;
            foreach ($items as $item) {
                // Quantity is a count in hundredths (1.5 is 150), so the line is unit price times that, over 100.
                $unitMinor = Money::toMinor($item['unit_price']);
                $quantityHundredths = Money::toMinor($item['quantity']);
                $amountMinor = Money::ratio($unitMinor, $quantityHundredths, 100);

                $totalMinor += $amountMinor;
                $invoice->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => Money::fromMinor($unitMinor),
                    'amount' => Money::fromMinor($amountMinor),
                ]);
            }

            $invoice->update(['total' => Money::fromMinor($totalMinor)]);

            return $invoice;
        });
    }

    /**
     * Records a payment against an invoice. The invoice row is locked and the balance is checked again
     * inside that lock, so two payments arriving together cannot both pass the check and overpay.
     */
    public function recordPayment(Invoice $invoice, float|string $amount, string $paidOn, string $method, ?string $reference, User $actor): Payment
    {
        $amountMinor = Money::toMinor($amount);

        return DB::transaction(function () use ($invoice, $amountMinor, $paidOn, $method, $reference, $actor) {
            $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'void') {
                throw new InvalidArgumentException('This invoice is void and cannot take payments.');
            }

            $balanceMinor = Money::toMinor($locked->total) - Money::toMinor($locked->paid_total);
            if ($amountMinor <= 0 || $amountMinor > $balanceMinor) {
                throw new InvalidArgumentException('The payment must be more than zero and no more than the balance of '.Money::fromMinor($balanceMinor).'.');
            }

            $payment = $locked->payments()->create([
                'amount' => Money::fromMinor($amountMinor), 'paid_on' => $paidOn, 'method' => $method,
                'reference' => $reference, 'recorded_by' => $actor->id,
            ]);

            $paidMinor = Money::toMinor($locked->paid_total) + $amountMinor;
            $locked->update([
                'paid_total' => Money::fromMinor($paidMinor),
                'status' => $paidMinor >= Money::toMinor($locked->total) ? 'paid' : 'part_paid',
            ]);

            $invoice->setRawAttributes($locked->getAttributes());

            return $payment;
        });
    }
}
