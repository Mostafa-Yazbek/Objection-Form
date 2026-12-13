<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AuditLog extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'event',
        'auditable_type',
        'auditable_id',
        'request_id',
        'ip_address',
        'user_agent',
        'old_values',
        'new_values',
        'created_at'
    ];
    protected $casts = [
        'old_values' => 'encrypted:array',
        'new_values' => 'encrypted:array',
        'created_at' => 'datetime'
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
