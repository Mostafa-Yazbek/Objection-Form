<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class FingerprintCapture extends Model
{
    protected $fillable = [
        'complaint_form_id',
        'provider',
        'device_serial',
        'template',
        'quality',
        'verification_status',
        'captured_by',
        'captured_at'
    ];
    protected $casts = [
        'template' => 'encrypted',
        'quality' => 'integer',
        'captured_at' => 'datetime'
    ];
    protected $hidden = [
        'template'
    ];
    public function complaintForm(): BelongsTo
    {
        return $this->belongsTo(ComplaintForm::class);
    }
    public function capturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'captured_by');
    }
}
