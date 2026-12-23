<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One consultant's pay for one month. Editable by an admin only until it is marked paid. */
class SalaryLog extends Model
{
    use Auditable;

    protected $fillable = [
        'user_id', 'period', 'base_salary', 'commission_total', 'deductions', 'net', 'currency', 'status', 'paid_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'base_salary' => 'decimal:2', 'commission_total' => 'decimal:2', 'deductions' => 'decimal:2',
            'net' => 'decimal:2', 'paid_at' => 'datetime',
        ];
    }

    public function consultant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
