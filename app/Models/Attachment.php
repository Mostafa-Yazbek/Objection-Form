<?php
namespace App\Models;
use App\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Attachment extends Model
{
    protected $fillable = [
        'complaint_form_id',
        'type',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size',
        'sha256',
        'uploaded_by'
    ];
    protected $casts = [
        'type' => AttachmentType::class,
        'size' => 'integer'
    ];
    protected $hidden = [
        'path',
        'sha256'
    ];
    public function complaintForm(): BelongsTo
    {
        return $this->belongsTo(ComplaintForm::class);
    }
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
