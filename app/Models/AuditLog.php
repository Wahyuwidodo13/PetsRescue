<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $guarded = [];
    protected $casts = ['meta' => 'array'];

    public static function record(?int $actorId, string $action, array $meta = []): self
    {
        return self::create(['actor_id' => $actorId, 'action' => $action, 'meta' => $meta]);
    }
}
