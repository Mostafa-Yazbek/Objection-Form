<?php
namespace App\Http\Requests;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $user = $this->route('user');
        return ['name' => ['sometimes', 'string', 'max:150'], 'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)], 'password' => ['sometimes', 'nullable', 'string', 'min:12', 'max:255'], 'role' => ['sometimes', Rule::enum(UserRole::class)], 'is_active' => ['sometimes', 'boolean']];
    }
}
