<?php

namespace Database\Seeders;

use App\Models\UserRole;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $roles = [
            [
                'id' => 1,
                'name' => 'admin',
                'description' => 'Administrador do sistema.'
            ],
            [
                'id' => 2,
                'name' => 'coach',
                'description' => 'Treinador de futevôlei.'
            ],
            [
                'id' => 3,
                'name' => 'aux',
                'description' => 'Auxiliar do treinador de futevôlei.'
            ],
            [
                'id' => 4,
                'name' => 'athlete',
                'description' => 'Atleta de futevôlei.'
            ],
            [
                'id' => 5,
                'name' => 'user',
                'description' => 'Usuário do sistema.'
            ],
        ];

        foreach($roles as $r) {
            UserRole::create($r);
        }
        
    }
}
