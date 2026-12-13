<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\PrintRequest;
use App\Models\ComplaintForm;
use App\Services\PrintService;
use App\Support\ApiResponse;
class PrintController extends Controller
{
    public function __construct(private PrintService $service)
    {
    }
    public function preview(ComplaintForm $complaintForm)
    {
        $this->authorize(
            'view',
            $complaintForm
        );
        return ApiResponse::success(
            $this->service->printableData($complaintForm->load('locations'))
        );
    }
    public function store(PrintRequest $request, ComplaintForm $complaintForm)
    {
        $this->authorize(
            'print',
            $complaintForm
        );
        $job = $this->service->createJob(
            $complaintForm,
            $request->user()->id,
            $request->integer('copies')
        );
        return ApiResponse::success(

            [
                'id' => $job->id,
                'status' => $job->status,
                'copies' => $job->copies,
                'printable_hash' => $job->printable_hash,
                'form_id' => $job->complaint_form_id,
                'form_number' => $job->complaintForm->form_number
            ],
            'Print job created',
            201
        );
    }
}
