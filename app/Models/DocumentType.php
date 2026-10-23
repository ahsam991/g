<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'is_required', 'max_size_kb',
        'allowed_mimes', 'applies_to', 'has_expiry', 'sort_order', 'active',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'has_expiry' => 'boolean',
            'active' => 'boolean',
            'max_size_kb' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    /** Lower-case extensions this field accepts. Empty means the global list applies. */
    public function allowedMimesArray(): array
    {
        return array_values(array_filter(array_map(
            fn (string $ext) => strtolower(trim($ext)),
            explode(',', (string) $this->allowed_mimes),
        )));
    }

    /** The name used in file names, e.g. "passport" or "academic_transcript". */
    public function fieldName(): string
    {
        return str_replace('-', '_', $this->slug);
    }

    /** Whether this field is asked of a student of the given type (home, international, or null if not yet known). */
    public function appliesTo(?string $studentType): bool
    {
        return $this->applies_to === 'both' || $studentType === null || $this->applies_to === $studentType;
    }

    protected static function booted(): void
    {
        // The field name is part of every stored file name, so it cannot change once a file exists.
        static::updating(function (self $type) {
            if ($type->isDirty('slug') && $type->documents()->exists()) {
                throw new \DomainException('The field name cannot be changed after files have been uploaded for it.');
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }
}
