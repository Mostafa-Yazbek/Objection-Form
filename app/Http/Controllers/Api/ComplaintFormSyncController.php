<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\SyncComplaintFormRequest;
use App\Http\Resources\ComplaintFormResource;
use App\Models\ComplaintForm;
use App\Services\AttachmentService;
use App\Services\AuditService;
use App\Services\ComplaintFormService;
use App\Services\PrintService;
use App\Models\FingerprintCapture;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\DB;
class ComplaintFormSyncController extends Controller
{
    public function __construct(private ComplaintFormService $forms, private AttachmentService $attachments, private PrintService $printing, private AuditService $audit)
    {
    }
    public function store(SyncComplaintFormRequest $request)
    {
        return $this->sync($request, null);
    }
    public function update(SyncComplaintFormRequest $request, ComplaintForm $complaintForm)
    {
        $this->authorize(
            'update',
            $complaintForm
        );
        return $this->sync(
            $request,
            $complaintForm
        );
    }
    private function sync(SyncComplaintFormRequest $request, ?ComplaintForm $form)
    {
        $data = $request->validated();
        $files = $request->file('attachments', []);
        $fingerprint = $data['fingerprint'] ?? null;
        $submit = (bool) ($data['submit'] ?? false);
        $print = (bool) ($data['print'] ?? false);
        $copies = (int) ($data['copies'] ?? 1);
        unset($data['attachments'], $data[
            'fingerprint'], $data['submit'], $data['print'], $data['copies']);
        $result = DB::transaction(
            function () use ($request, $form, $data, $files, $fingerprint, $submit, $print, $copies) {
                $form = $form ? $this->forms->update(
                    $form,
                    $data,
                    $request->user()->id
                ) : $this->forms->create($data, $request->user()->id);
                foreach ($files as $type => $file) {
                    if ($file) {
                        $this->attachments->store($form, $file, $type, $request->user()->id);
                    }
                }
                if ($fingerprint) {
                    $capture = FingerprintCapture::create(
                        $fingerprint + [
                            'complaint_form_id' => $form->id,
                            'captured_by' => $request->user()->id,
                            'captured_at' => now()
                        ]
                    );
                    $this->audit->record(
                        'fingerprint_captured',
                        $capture,
                        null,
                        [
                            'quality' => $capture->quality,
                            'verification_status' => $capture->verification_status
                        ]
                    );
                }
                if ($submit) {
                    $form = $this->forms->submit(
                        $form,
                        $request->user()->id
                    );
                }
                $job = null;
                if ($print) {
                    $job = $this->printing->createJob(
                        $form,
                        $request->user()->id,
                        $copies
                    );
                }
                return [
                    $form->load([
                        'locations',
                        'attachments',
                        'fingerprints'
                    ]),
                    $job
                ];
            }
        );
        return ApiResponse::success([
            'form' => new ComplaintFormResource($result[0]),
            'print_job' => $result[1] ? [
                'id' => $result[1]->id,
                'status' => $result[1]->status,
                'copies' => $result[1]->copies,
                'printable_hash' => $result[1]->printable_hash,
                'form_id' => $result[1]->complaint_form_id,
                'form_number' => $result[1]->complaintForm->form_number
            ] : null
        ], 'Synchronized', $form ? 200 : 201);
    }
}
