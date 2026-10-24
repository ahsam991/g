<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commission extends Model
{
    use Auditable;

    public const STATUSES = ['pending', 'approved', 'paid'];

    protected $fillable = [
        'application_id', 'consultant_id', 'university_commission', 'rate_percent', 'split_percent', 'amount',
        'currency', 'status', 'approved_by', 'approved_at', 'paid_at', 'salary_log_id',
    ];

    protected function casts(): array
    {
        return [
            'university_commission' => 'decimal:2', 'rate_percent' => 'decimal:2', 'split_percent' => 'decimal:2',
            'amount' => 'decimal:2', 'approved_at' => 'datetime', 'paid_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function consultant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consultant_id');
    }
}
