<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->string('email'))->where('is_active', true)->first();
        abort_unless($user && Hash::check($request->string('password'), $user->password), 422, 'Invalid credentials');
        $token = $user->createToken('tablet')->plainTextToken;
        return ApiResponse::success(['token' => $token, 'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role->value]], 'Authenticated');
    }
    public function me()
    {
        $user = request()->user();
        return ApiResponse::success(['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role->value]);
    }
    public function logout()
    {
        request()->user()->currentAccessToken()?->delete();
        return ApiResponse::success(null, 'Logged out');
    }
}
