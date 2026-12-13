<?php
namespace App\Http\Requests;
use App\Enums\ObjectionClassification;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreComplaintFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'family_name' => ['required', 'string', 'max:100'],
            'father_name' => ['required', 'string', 'max:100'],
            'mother_name' => ['required', 'string', 'max:150'],
            'national_id' => ['nullable', 'string', 'max:50'],
            'identity_document_type' => ['required', Rule::in(['personal_id', 'passport', 'civil_record'])],
            'applicant_capacity' => ['required', Rule::in(['original', 'agent', 'guardian'])],
            'phone' => ['required', 'string', 'max:30'],
            'current_address' => ['required', 'string', 'max:500'],
            'property_number' => ['required', 'string', 'max:100'],
            'location_ids' => ['required', 'array', 'min:1'],
            'location_ids.*' => ['integer', 'distinct', 'exists:locations,id'],
            'property_type' => ['required', Rule::in(['residential', 'agricultural', 'commercial', 'irregular'])],
            'ownership_share' => ['required', Rule::in(['full', 'from_75_to_100', 'from_50_to_75', 'less_than_50'])],
            'objection_reason' => ['required', 'string', 'max:5000'],
            'internal_classification' => ['nullable', 'array'],
            'internal_classification.reason_code' => ['nullable', Rule::enum(ObjectionClassification::class)],
            'tablet_id' => ['nullable', 'string', 'max:150']
        ];
    }
}
