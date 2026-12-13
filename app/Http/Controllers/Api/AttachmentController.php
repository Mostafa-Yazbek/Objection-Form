<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\AttachmentRequest;
use App\Models\Attachment;
use App\Models\ComplaintForm;
use App\Services\AttachmentService;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Storage;
class AttachmentController extends Controller
{
    public function __construct(private AttachmentService $service)
    {
    }
    public function store(AttachmentRequest $request, ComplaintForm $complaintForm)
    {
        $this->authorize('update', $complaintForm);
        $attachment = $this->service->store(
            $complaintForm, 
            $request->file('file'), 
            $request->string('type'), 
            $request->user()->id);

        return ApiResponse::success([
            'id'=> $attachment->id,
             'type' => $attachment->type->value,
              'original_name' => $attachment->original_name],
               'Uploaded',
               201);
    }
    public function download(ComplaintForm $complaintForm, Attachment $attachment)
    {
        $this->authorize('view', $complaintForm);
        abort_unless($attachment->complaint_form_id === $complaintForm->id, 404);
        return Storage::disk($attachment->disk)
        ->download($attachment->path, $attachment->original_name);
    }
    public function destroy(ComplaintForm $complaintForm, Attachment $attachment)
    {
        $this->authorize('update', $complaintForm);
        abort_unless($attachment->complaint_form_id === $complaintForm->id, 404);
        $this->service->delete($attachment);
        return ApiResponse::success(null, 'Deleted');
    }
}
