<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Any file a staff member attaches to a student, stored on the private disk under a server-made name. */
class CandidateAttachment extends Model
{
    use Auditable;

    public const MAX_KILOBYTES = 20480;

    /** Extensions that could run code or render active content if ever served inline. Refused on upload. */
    public const BLOCKED_EXTENSIONS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar', 'phps', 'cgi', 'pl', 'py', 'sh', 'bash',
        'exe', 'msi', 'bat', 'cmd', 'com', 'scr', 'jar', 'js', 'asp', 'aspx', 'jsp', 'htaccess', 'html', 'htm', 'svg',
    ];

    protected $fillable = [
        'candidate_id', 'label', 'original_name', 'stored_path', 'mime', 'size_bytes', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return ['size_bytes' => 'integer'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
