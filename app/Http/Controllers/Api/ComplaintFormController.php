<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintFormRequest;
use App\Http\Requests\UpdateComplaintFormRequest;
use App\Http\Resources\ComplaintFormResource;
use App\Models\ComplaintForm;
use App\Services\ComplaintFormService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class ComplaintFormController extends Controller
{
    public function __construct(private ComplaintFormService $service)
    {
    }

    public function index(Request $request)
    {
        $query = ComplaintForm::with('locations');

        if (!$request->user()->isAdmin()) {
            $query->where('created_by', $request->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $forms = $query->latest()->paginate(min((int) $request->input('per_page', 20), 100));

        return ApiResponse::success(
            data: ComplaintFormResource::collection($forms->items()),
            message: 'Forms',
            status: 200,
            meta: [
                'current_page' => $forms->currentPage(),
                'last_page' => $forms->lastPage(),
                'per_page' => $forms->perPage(),
                'total' => $forms->total(),
            ]
        );
    }

    public function store(StoreComplaintFormRequest $request)
    {
        $form = $this->service->create($request->validated(), $request->user()->id);

        return ApiResponse::success(new ComplaintFormResource($form), 'Created', 201);
    }

    public function show(ComplaintForm $complaintForm)
    {
        $this->authorize('view', $complaintForm);

        return ApiResponse::success(new ComplaintFormResource($complaintForm->load(['locations', 'attachments', 'fingerprints'])));
    }

    public function update(UpdateComplaintFormRequest $request, ComplaintForm $complaintForm)
    {
        $this->authorize('update', $complaintForm);

        $form = $this->service->update($complaintForm, $request->validated(), $request->user()->id);

        return ApiResponse::success(new ComplaintFormResource($form), 'Updated');
    }

    public function submit(ComplaintForm $complaintForm)
    {
        $this->authorize('update', $complaintForm);

        $form = $this->service->submit($complaintForm, request()->user()->id);

        return ApiResponse::success(new ComplaintFormResource($form), 'Submitted');
    }
}