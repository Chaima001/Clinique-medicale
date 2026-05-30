<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'medecin']);
        Role::create(['name' => 'receptionniste']);
        Role::create(['name' => 'infirmier']);
        Role::create(['name' => 'patient']);

    }
}