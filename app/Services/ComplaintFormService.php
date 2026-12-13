<?php
namespace App\Services;
use App\Enums\ComplaintStatus;
use App\Models\ComplaintForm;
use Illuminate\Support\Facades\DB;
class ComplaintFormService
{
    public function __construct(private AuditService $audit)
    {
    }
    public function create(array $data, int $userId): ComplaintForm
    {
        return DB::transaction(function () use ($data, $userId) {
            $locations = $data['location_ids'] ?? [];
            unset($data['location_ids']);
            $data['created_by'] = $userId;
            $data['received_by'] = $userId;
            $data['form_number'] = $this->nextFormNumber();
            $data['status'] = ComplaintStatus::DRAFT;
            $form = ComplaintForm::create($data);
            $form->locations()->sync($locations);
            $this->audit->record('complaint_created', $form, null, $form->fresh()->toArray());
            return $form->load('locations');
        });
    }
    public function update(ComplaintForm $form, array $data, int $userId): ComplaintForm
    {
        return DB::transaction(function () use ($form, $data, $userId) {
            abort_unless($form->status === ComplaintStatus::DRAFT || auth()->user()?->isSuperAdmin(), 422, 'Only draft forms can be edited');
            $old = $form->toArray();
            $locations = $data['location_ids'] ?? null;
            unset($data['location_ids']);
            $form->fill($data);
            $form->received_by = $userId;
            $form->save();
            if ($locations !== null) {
                $form->locations()->sync($locations);
            }
            $this->audit->record('complaint_updated', $form, $old, $form->fresh()->toArray());
            return $form->load('locations');
        });
    }
    public function submit(ComplaintForm $form, int $userId): ComplaintForm
    {
        return DB::transaction(function () use ($form, $userId) {
            abort_unless($form->status === ComplaintStatus::DRAFT, 422, 'Only draft forms can be submitted');
            abort_unless($form->attachments()->where('type', 'identity_document')->exists(), 422, 'Identity document is required');
            $old = $form->toArray();
            $form->update(['status' => ComplaintStatus::SUBMITTED, 'submitted_at' => now(), 'archived_at' => now(), 'archived_by' => $userId, 'received_by' => $userId]);
            $this->audit->record('complaint_submitted_and_archived', $form, $old, $form->fresh()->toArray());
            return $form->load('locations');
        });
    }
    public function nextFormNumber(): string
    {
        do {
            $number = now()->format('YmdHis') . '-' . str()->upper(str()->uuid()->toString());
        } while (ComplaintForm::where('form_number', $number)->exists());
        return $number;
    }
}
