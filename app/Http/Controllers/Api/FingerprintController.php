<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\FingerprintRequest;
use App\Models\ComplaintForm;
use App\Models\FingerprintCapture;
use App\Services\AuditService;
use App\Support\ApiResponse;
class FingerprintController extends Controller
{
    public function __construct(private AuditService $audit)
    {
    }
    public function store(FingerprintRequest $request, ComplaintForm $complaintForm)
    {
        $this->authorize('update', $complaintForm);
        $capture = FingerprintCapture::create($request->validated()
         + ['complaint_form_id' => $complaintForm->id,
          'captured_by' => $request->user()->id,
           'captured_at' => now()]);
        $this->audit->record(
            'fingerprint_captured',
             $capture, null,
              ['quality' => $capture->quality,
               'verification_status' => $capture->verification_status
               ]);
        return ApiResponse::success([
            'id' => $capture->id, 
            'quality' => $capture->quality, 
            'verification_status' => $capture->verification_status],
             'Fingerprint captured',
              201);
    }
}
