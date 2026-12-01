<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class Audit
{
    public static function log(
        string $action,
        ?Model $subject = null,
        array $old = [],
        array $new = [],
        ?string $description = null,
        ?Authenticatable $by = null,
    ): void {
        try {
            $user = $by ?? auth()->user();

            AuditLog::create([
                'user_id'       => $user?->getAuthIdentifier(),
                'user_name'     => $user?->name,
                'action'        => $action,
                'subject_type'  => $subject ? class_basename($subject) : null,
                'subject_id'    => $subject?->getKey(),
                'subject_label' => $subject ? self::label($subject) : null,
                'old_values'    => $old ?: null,
                'new_values'    => $new ?: null,
                'description'   => $description,
                'ip_address'    => request()->ip(),
                'source'        => app()->runningInConsole() ? 'system' : (request()->is('api/*') ? 'api' : 'web'),
                'created_at'    => now(),
            ]);
        } catch (Throwable $e) {
            report($e);   // a logging problem must never break the real action
        }
    }

    private static function label(Model $m): string
    {
        return match (true) {
            method_exists($m, 'auditLabel') => $m->auditLabel(),
            isset($m->name)                 => (string) $m->name,
            default                         => '#' . $m->getKey(),
        };
    }
}