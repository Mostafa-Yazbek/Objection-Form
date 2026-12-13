<?php
namespace App\Models;
use App\Enums\ApplicantCapacity;
use App\Enums\ComplaintStatus;
use App\Enums\DocumentType;
use App\Enums\OwnershipShare;
use App\Enums\PropertyType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ComplaintForm extends Model
{
    use HasUuids, HasFactory;
    protected $fillable = [
        'form_number',
        'first_name',
        'family_name',
        'father_name',
        'mother_name',
        'national_id',
        'identity_document_type',
        'applicant_capacity',
        'phone',
        'current_address',
        'property_number',
        'property_type',
        'ownership_share',
        'objection_reason',
        'internal_classification',
        'status',
        'created_by',
        'received_by',
        'submitted_at',
        'printed_at'
    ];
    protected $casts = [
        'identity_document_type' => DocumentType::class,
        'applicant_capacity' => ApplicantCapacity::class,
        'property_type' => PropertyType::class,
        'ownership_share' => OwnershipShare::class,
        'status' => ComplaintStatus::class,
        'submitted_at' => 'datetime',
        'printed_at' => 'datetime',
        'internal_classification' => 'encrypted:array'
    ];
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class);
    }
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
    public function fingerprints(): HasMany
    {
        return $this->hasMany(FingerprintCapture::class);
    }
    public function printJobs(): HasMany
    {
        return $this->hasMany(PrintJob::class);
    }
}
