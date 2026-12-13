<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class FingerprintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'provider' => ['required', 'string', 'max:100'],
            'device_serial' => ['required', 'string', 'max:150'],
            'template' => ['required', 'string', 'max:50000'],
            'quality' => ['required', 'integer', 'min:0', 'max:100'],
            'verification_status' => ['required', 'string', 'in:captured,verified,rejected']
        ];
    }
}
