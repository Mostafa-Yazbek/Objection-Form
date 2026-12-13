<?php
namespace App\Http\Requests;
class UpdateComplaintFormRequest extends StoreComplaintFormRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        foreach ([
            'first_name',
            'family_name',
            'father_name',
            'mother_name',
            'identity_document_type',
            'applicant_capacity',
            'phone',
            'current_address',
            'property_number',
            'location_ids',
            'property_type',
            'ownership_share',
            'objection_reason'
        ] as $field) {
            $rules[$field][0] = 'sometimes';
        }
        return $rules;
    }
}
