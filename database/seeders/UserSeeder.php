<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('tag', 'admin')->firstOrFail();
        $operatorRole = Role::where('tag', 'operator')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@hosting-support.local'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Admin Soporte',
                'password' => 'ChangeMe123!*',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operador@hosting-support.local'],
            [
                'role_id' => $operatorRole->id,
                'name' => 'Operador Soporte',
                'password' => 'ChangeMe123!*',
            ]
        );
    }
}
