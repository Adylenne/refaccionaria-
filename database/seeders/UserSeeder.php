<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Ejecuta los usuarios iniciales.
     */
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $employeeRole = Role::where('slug', 'employee')->first();

        User::updateOrCreate(
            ['email' => 'admin@refaccionaria.test'],
            [
                'role_id' => $adminRole?->id,
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'empleado@refaccionaria.test'],
            [
                'role_id' => $employeeRole?->id,
                'name' => 'Empleado',
                'password' => Hash::make('password'),
                'active' => true,
            ]
        );
    }
}