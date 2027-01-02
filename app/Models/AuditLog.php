<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'action', 'resource_type', 'resource_id',
        'ip_address', 'user_agent', 'status',
    ];

    protected static function booted(): void
    {
        // Lecture seule : une ligne écrite n'est ni modifiée ni supprimée.
        static::updating(fn () => throw new LogicException('Journal en lecture seule.'));
        static::deleting(fn () => throw new LogicException('Journal en lecture seule.'));
    }

    public static function record(string $action, string $status, ?int $userId = null, ?string $resourceType = null, ?int $resourceId = null): self
    {
        $userAgent = request()->userAgent();

        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'status' => $status,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'ip_address' => request()->ip(),
            'user_agent' => $userAgent === null ? null : mb_substr($userAgent, 0, 255),
        ]);
    }
}
