<?php
namespace Database\Seeders;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(LocationSeeder::class);
        foreach ([
            ['name' => env('SUPER_ADMIN_NAME', 'Super Admin'), 'email' => env('SUPER_ADMIN_EMAIL'), 'password' => env('SUPER_ADMIN_PASSWORD'), 'role' => UserRole::SUPER_ADMIN],
            ['name' => env('DATA_ENTRY_NAME', 'Data Entry'), 'email' => env('DATA_ENTRY_EMAIL'), 'password' => env('DATA_ENTRY_PASSWORD'), 'role' => UserRole::DATA_ENTRY],
            ['name' => env('VIEWER_NAME', 'Viewer'), 'email' => env('VIEWER_EMAIL'), 'password' => env('VIEWER_PASSWORD'), 'role' => UserRole::VIEWER],
        ] as $user) {
            if (!$user['email'] || !$user['password']) {
                continue;
            }
            User::updateOrCreate(['email' => $user['email']], ['name' => $user['name'], 'password' => Hash::make($user['password']), 'role' => $user['role'], 'is_active' => true]);
        }
    }
}
