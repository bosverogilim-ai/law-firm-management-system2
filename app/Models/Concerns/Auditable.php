<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Records create / update / delete events to the audit_logs table.
 * Apply with `use Auditable;` on any model that should be tracked.
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn (Model $m) => $m->writeAudit('created', null, $m->getAttributes()));

        static::updated(function (Model $m) {
            $changes = $m->getChanges();
            unset($changes['updated_at']);
            if (! empty($changes)) {
                $original = array_intersect_key($m->getOriginal(), $changes);
                $m->writeAudit('updated', $original, $changes);
            }
        });

        static::deleted(fn (Model $m) => $m->writeAudit('deleted', $m->getOriginal(), null));
    }

    public function writeAudit(string $event, ?array $old, ?array $new): void
    {
        // Avoid recursion / noise
        if ($this instanceof AuditLog) {
            return;
        }

        try {
            AuditLog::create([
                'user_id'        => auth()->id(),
                'event'          => $event,
                'auditable_type' => static::class,
                'auditable_id'   => $this->getKey(),
                'old_values'     => $this->scrub($old),
                'new_values'     => $this->scrub($new),
                'ip_address'     => request()->ip(),
                'user_agent'     => substr((string) request()->userAgent(), 0, 255),
            ]);
        } catch (\Throwable $e) {
            // Never let auditing break the primary operation
            report($e);
        }
    }

    protected function scrub(?array $values): ?array
    {
        if (empty($values)) {
            return $values;
        }
        foreach (['password', 'remember_token'] as $secret) {
            if (array_key_exists($secret, $values)) {
                $values[$secret] = '••••••';
            }
        }
        return $values;
    }
}
