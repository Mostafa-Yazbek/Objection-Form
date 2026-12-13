<?php
namespace App\Http\Requests;
use Illuminate\Validation\Rule;
class SyncComplaintFormRequest extends StoreComplaintFormRequest
{
    public function rules(): array
    {
        return parent::rules()+[
            'submit'=>['nullable','boolean'],
            'print'=>['nullable','boolean'],
            'copies'=>['nullable','integer','min:1','max:10'],
            'attachments'=>['nullable','array'],
            'attachments.identity_document'=>['nullable','file','max:10240','mimes:jpg,jpeg,png,pdf'],
            'attachments.ownership_proof'=>['nullable','file','max:10240','mimes:jpg,jpeg,png,pdf'],
            'attachments.power_of_attorney'=>['nullable','file','max:10240','mimes:jpg,jpeg,png,pdf'],
            'attachments.family_statement'=>['nullable','file','max:10240','mimes:jpg,jpeg,png,pdf'],
            'fingerprint'=>['nullable','array'],
            'fingerprint.provider'=>['required_with:fingerprint','string','max:100'],
            'fingerprint.device_serial'=>['required_with:fingerprint','string','max:150'],
            'fingerprint.template'=>['required_with:fingerprint','string','max:50000'],
            'fingerprint.quality'=>['required_with:fingerprint','integer','min:0','max:100'],
            'fingerprint.verification_status'=>['required_with:fingerprint','string','in:captured,verified,rejected'],
        ];
    }
}
