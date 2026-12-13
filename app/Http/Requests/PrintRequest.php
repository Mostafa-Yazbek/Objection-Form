<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class PrintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return ['copies' => ['required', 'integer', 'min:1', 'max:10']];
    }
}
