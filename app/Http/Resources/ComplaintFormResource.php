<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ComplaintFormResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'form_number' => $this->form_number,
            'status' => $this->status?->value,
            'created_at' => $this->created_at?->toISOString(),
            'submitted_at' => $this->submitted_at?->toISOString(),
            'printed_at' => $this->printed_at?->toISOString(),
            'archived_at' => $this->archived_at?->toISOString(),
            'tablet_id' => $this->tablet_id,
            'applicant' => ['first_name' => $this->first_name, 'family_name' => $this->family_name, 'father_name' => $this->father_name, 'mother_name' => $this->mother_name, 'national_id' => $this->national_id, 'identity_document_type' => $this->identity_document_type?->value, 'applicant_capacity' => $this->applicant_capacity?->value, 'phone' => $this->phone, 'current_address' => $this->current_address],
            'property' => ['number' => $this->property_number, 'locations' => $this->whenLoaded('locations', fn() => $this->locations->map(fn($location) => ['id' => $location->id, 'code' => $location->code, 'name' => $location->name])), 'type' => $this->property_type?->value, 'ownership_share' => $this->ownership_share?->value],
            'objection_reason' => $this->objection_reason,
            'internal_classification' => $this->when($request->user()?->isDataEntry() || $request->user()?->isSuperAdmin(), $this->internal_classification),
            'attachments' => $this->whenLoaded('attachments', fn() => $this->attachments->map(fn($file) => ['id' => $file->id, 'type' => $file->type?->value, 'original_name' => $file->original_name, 'mime_type' => $file->mime_type, 'size' => $file->size])),
            'fingerprints' => $this->whenLoaded('fingerprints', fn() => $this->fingerprints->map(fn($fingerprint) => ['id' => $fingerprint->id, 'provider' => $fingerprint->provider, 'device_serial' => $fingerprint->device_serial, 'quality' => $fingerprint->quality, 'verification_status' => $fingerprint->verification_status, 'captured_at' => $fingerprint->captured_at?->toISOString()]))
        ];
    }
}
