<?php
namespace App\Http\Controllers\Api;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()->select(['id', 'name', 'email', 'role', 'is_active', 'created_at'])->latest()->paginate(min((int) $request->input('per_page', 20), 100));
        return ApiResponse::success($users->items(), 'Users', 200, ['current_page' => $users->currentPage(), 'last_page' => $users->lastPage(), 'per_page' => $users->perPage(), 'total' => $users->total()]);
    }
    public function store(UserStoreRequest $request)
    {
        $user = User::create($request->validated());
        return ApiResponse::success(['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role->value, 'is_active' => $user->is_active], 'User created', 201);
    }
    public function update(UserUpdateRequest $request, User $user)
    {
        if ($user->is($request->user()) && $request->filled('is_active') && !$request->boolean('is_active')) {
            abort(422, 'You cannot deactivate your own account');
        }
        $data = $request->validated();
        if (array_key_exists('password', $data) && $data['password'] === null) {
            unset($data['password']);
        }
        $user->update($data);
        if ($request->filled('password')) {
            $user->tokens()->delete();
        }
        return ApiResponse::success(['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role->value, 'is_active' => $user->is_active], 'User updated');
    }
    public function destroy(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 422, 'You cannot deactivate your own account');
        $user->update(['is_active' => false]);
        $user->tokens()->delete();
        return ApiResponse::success(null, 'User deactivated');
    }
    public function roles()
    {
        return ApiResponse::success(array_map(fn(UserRole $role) => ['value' => $role->value, 'label' => match ($role) { UserRole::VIEWER => 'مستعلم', UserRole::DATA_ENTRY => 'مدخل', UserRole::SUPER_ADMIN => 'Super Admin'}], UserRole::cases()), 'Roles');
    }
}
