<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PrintJob extends Model
{
    use HasUuids;
    protected $fillable = [
        'complaint_form_id',
        'requested_by',
        'copies',
        'status',
        'printable_hash',
        'failure_reason',
        'printed_at'
    ];
    protected $casts = [
        'copies' => 'integer',
        'printed_at' => 'datetime'
    ];
    public function complaintForm(): BelongsTo
    {
        return $this->belongsTo(ComplaintForm::class);
    }
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
