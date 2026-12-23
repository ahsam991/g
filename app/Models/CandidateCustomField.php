<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** An extra labelled detail a staff member adds to one student, e.g. "Preferred call time: evenings". */
class CandidateCustomField extends Model
{
    use Auditable;

    protected $fillable = ['candidate_id', 'label', 'value', 'created_by'];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
