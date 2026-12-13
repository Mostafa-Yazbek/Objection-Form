<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class AttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'type' => ['required', 
            Rule::in(['identity_document', 'ownership_proof', 'power_of_attorney', 'family_statement'])
            ],
                
            'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,pdf']];
    }
}
