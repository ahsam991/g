<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Intake extends Model
{
    protected $fillable = ['name', 'month', 'sort_order', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'month' => 'integer', 'sort_order' => 'integer'];
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_intakes')
            ->withPivot('application_deadline')
            ->withTimestamps();
    }

    public function scopeActive($q)
    {
        return $q->where('active', true)->orderBy('sort_order');
    }
}
