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
            [
                'name' => env('ADMIN_ONE_NAME', 'Admin One'),
                'email' => env('ADMIN_ONE_EMAIL'),
                'password' => env('ADMIN_ONE_PASSWORD'),
                'role' => UserRole::ADMIN
            ],
            [
                'name' => env('ADMIN_TWO_NAME', 'Admin Two'),
                'email' => env('ADMIN_TWO_EMAIL'),
                'password' => env('ADMIN_TWO_PASSWORD'),
                'role' => UserRole::ADMIN
            ],
            [
                'name' => env('DATA_ENTRY_NAME', 'Data Entry'),
                'email' => env('DATA_ENTRY_EMAIL'),
                'password' => env('DATA_ENTRY_PASSWORD'),
                'role' => UserRole::DATA_ENTRY
            ]
        ] as $user) {
            if (!$user['email'] || !$user['password']) {
                continue;
            }
            User::updateOrCreate([
                'email' => $user['email']
            ], [
                'name' => $user['name'],
                'password' => Hash::make($user['password']),
                'role' => $user['role'],
                'is_active' => true
            ]);
        }
    }
}
