<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Records events that are not a plain create, update or delete: exports,
 * downloads, anonymisation, backups. The model-level Auditable trait covers the rest.
 */
class AuditTrail
{
    /** Keys that must never be written, matched case-insensitively. */
    private const REDACTED = [
        'password', 'remember_token', 'token', 'secret', 'two_factor', 'recovery',
    ];

    /** @param  array<string, mixed>  $context */
    public function record(string $action, ?Model $subject = null, array $context = []): AuditLog
    {
        $request = request();

        return AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $subject?->getMorphClass(),
            'auditable_id' => $subject?->getKey(),
            'after' => $context ? $this->redact($context) : null,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 512),
        ]);
    }

    /** @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function redact(array $values): array
    {
        foreach (array_keys($values) as $key) {
            foreach (self::REDACTED as $secret) {
                if (str_contains(strtolower((string) $key), $secret)) {
                    $values[$key] = '[redacted]';

                    continue 2;
                }
            }
        }

        return $values;
    }
}
