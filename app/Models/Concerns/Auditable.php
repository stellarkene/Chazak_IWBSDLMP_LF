<?php

namespace App\Models\Concerns;

use App\Support\Audit;
use Illuminate\Support\Arr;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn ($m) => Audit::log('created', $m, [], $m->auditClean($m->getAttributes())));

        static::updated(function ($m) {
            $changes = Arr::except($m->getChanges(), $m->auditIgnored());
            if (! $changes) {
                return;
            }

            $old = Arr::only($m->getOriginal(), array_keys($changes));
            Audit::log('updated', $m, $m->auditClean($old), $m->auditClean($changes));
        });

        static::deleted(fn ($m) => Audit::log('deleted', $m, $m->auditClean($m->getAttributes())));
    }

    public function auditIgnored(): array
    {
        return ['id', 'created_at', 'updated_at', 'remember_token'];
    }

    public function auditHidden(): array
    {
        return ['password'];
    }

    public function auditClean(array $attrs): array
    {
        $attrs = Arr::except($attrs, $this->auditIgnored());

        foreach ($this->auditHidden() as $key) {
            if (array_key_exists($key, $attrs)) {
                $attrs[$key] = '[hidden]';
            }
        }

        return $attrs;
    }
}