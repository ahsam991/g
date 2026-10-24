<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataRequest extends Model
{
    use Auditable;

    protected $fillable = ['candidate_id', 'type', 'status', 'reason', 'requested_by', 'handled_by', 'handled_at', 'response'];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
