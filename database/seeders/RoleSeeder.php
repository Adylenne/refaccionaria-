<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Ejecuta los registros iniciales.
     */
    public function run(): void
    {
        Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrador']
        );

        Role::updateOrCreate(
            ['slug' => 'employee'],
            ['name' => 'Empleado']
        );
    }
}