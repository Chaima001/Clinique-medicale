<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'voir patients',
            'créer patients',
            'modifier patients',
            'supprimer patients',
            'voir rendezvous',
            'créer rendezvous',
            'modifier rendezvous',
            'supprimer rendezvous',
            'approuver rendezvous',
            'voir profil',
            'modifier profil',
            'gérer roles',
            'gérer users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        Role::findByName('admin')
            ->syncPermissions(Permission::all());

        Role::findByName('medecin')
            ->syncPermissions([
                'voir patients',
                'voir rendezvous',
                'modifier rendezvous',
            ]);

        Role::findByName('receptionniste')
            ->syncPermissions([
                'voir patients',
                'créer patients',
                'modifier patients',
                'supprimer patients',
                'voir rendezvous',
                'créer rendezvous',
                'modifier rendezvous',
                'supprimer rendezvous',
                'approuver rendezvous',
            ]);

        Role::findByName('patient')
            ->syncPermissions([
                'voir profil',
                'modifier profil',
                'voir rendezvous',
            ]);
    }
}