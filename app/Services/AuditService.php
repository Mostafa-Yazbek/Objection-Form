<?php
namespace App\Services;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;
class AuditService
{
    public function record(string $event, ?object $model = null, ?array $old = null, ?array $new = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => auth()->id(),
            'event' => $event,
            'auditable_type' => $model?->getMorphClass(),
            'auditable_id' => $model?->getKey(),
            'request_id' => Request::header('X-Request-ID') ?: (string) str()->uuid(),
            'ip_address' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 1000),
            'old_values' => $old,
            'new_values' => $new,
            'created_at' => now()
        ]);
    }
}
