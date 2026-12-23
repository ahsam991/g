<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use Auditable;

    public const STATUSES = ['sent', 'part_paid', 'paid', 'void'];

    protected $fillable = [
        'number', 'candidate_id', 'application_id', 'issue_date', 'due_date', 'currency', 'status', 'total', 'paid_total', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return ['issue_date' => 'date', 'due_date' => 'date', 'total' => 'decimal:2', 'paid_total' => 'decimal:2'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderBy('paid_on');
    }

    public function balance(): float
    {
        return round((float) $this->total - (float) $this->paid_total, 2);
    }
}
