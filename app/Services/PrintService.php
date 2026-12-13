<?php
namespace App\Services;
use App\Enums\ComplaintStatus;
use App\Models\ComplaintForm;
use App\Models\PrintJob;
use Illuminate\Support\Facades\DB;
class PrintService
{
    public function __construct(private AuditService $audit)
    {
    }
    public function createJob(ComplaintForm $form, int $userId, int $copies): PrintJob
    {
        abort_unless(in_array($form->status, [
            ComplaintStatus::SUBMITTED,
            ComplaintStatus::PRINTED
        ], true), 422, 'Only submitted forms can be printed');
        $payload = $this->printableData($form);
        $job = DB::transaction(function () use ($form, $userId, $copies, $payload) {
            $job = PrintJob::create([
                'complaint_form_id' => $form->id,
                'requested_by' => $userId,
                'copies' => $copies,
                'status' => 'queued',
                'printable_hash' => hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
            ]);
            $form->update([
                'status' => ComplaintStatus::PRINTED,
                'printed_at' => now()
            ]);
            $this->audit->record(
                'print_job_created',
                $job,
                null,
                $job->toArray()
            );
            return $job;
        });
        return $job->load(
            'complaintForm'
        );
    }
    public function printableData(ComplaintForm $form): array
    {
        return [
            'form_number' => $form->form_number,
            'created_at' => $form->created_at?->toISOString(),
            'first_name' => $form->first_name,
            'family_name' => $form->family_name,
            'father_name' => $form->father_name,
            'mother_name' => $form->mother_name,
            'national_id' => $form->national_id,
            'identity_document_type' => $form->identity_document_type?->value,
            'applicant_capacity' => $form->applicant_capacity?->value,
            'phone' => $form->phone,
            'current_address' => $form->current_address,
            'property_number' => $form->property_number,
            'locations' => $form->locations->pluck('name')->values()->all(),
            'property_type' => $form->property_type?->value,
            'ownership_share' => $form->ownership_share?->value
        ];
    }
}
