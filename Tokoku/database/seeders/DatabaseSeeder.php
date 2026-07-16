<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed roles first (other seeders depend on them)
        $this->call(RoleSeeder::class);

        // 2. Seed categories
        $this->call(CategorySeeder::class);

        // 3. Create a default admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@tokoku.test'],
            [
                'name'     => 'Admin Tokoku',
                'phone'    => '081200000001',
                'password' => bcrypt('password'),
                'status'   => 'active',
            ]
        );

        $adminRole = Role::where('role_name', 'admin')->first();
        if ($adminRole && ! $admin->roles()->where('role_id', $adminRole->id)->exists()) {
            $admin->roles()->attach($adminRole->id);
        }

        $this->command->info("Admin seeded → email: admin@tokoku.test / password: password");
    }
}
