<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UniversityCampus extends Model
{
    use Auditable;

    protected $fillable = ['university_id', 'name', 'city', 'address'];

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }
}
