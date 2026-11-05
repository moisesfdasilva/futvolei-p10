<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $users = [
            [
                'cpf' => '995.963.970-06',
                'name' => 'Alfred',
                'lastname' => 'Thaddeus Crane Pennyworth',
                'email' => 'atc.pennyworth@gmail.com',
                'password' => '$2y$12$R1THOTOigGx7A1zp/RAu9OhxPzQJbdqj.crGOJqNPS8JYscz54wOC',
                'user_role_id' => 1
            ],
            [
                'cpf' => '802.749.953-60',
                'name' => 'Diana',
                'lastname' => 'Themyscira',
                'email' => 'd.themyscira@gmail.com',
                'password' => '$2y$12$VGVEKlVP11pwZTM6tA78nuWMSb6koq3L61BfxiSmkmGpvU250uT8i',
                'user_role_id' => 2
            ],
            [
                'cpf' => '519.072.494-52',
                'name' => 'Jean',
                'lastname' => 'Paul Valley',
                'email' => 'jp.valley@gmail.com',
                'password' => '$2y$12$Lw0.MSKekmMREqyaxc.fWeaOMj7y80qc2ZrNW7jYjH5n1I.syIqR.',
                'user_role_id' => 4
            ],
            [
                'cpf' => '787.729.800-63',
                'name' => 'Talia',
                'lastname' => 'al Ghul',
                'email' => 't.ghul@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 2
            ],
            [
                'cpf' => '368.261.626-83',
                'name' => 'Cassandra',
                'lastname' => 'Cain',
                'email' => 'c.cain@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 3
            ],
            [
                'cpf' => '337.651.712-71',
                'name' => 'Helena',
                'lastname' => 'Bertinelli',
                'email' => 'h.bertinelli@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 3
            ],
            [
                'cpf' => '333.332.457-15',
                'name' => 'Dinah',
                'lastname' => 'Drake',
                'email' => 'd.drake@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 4
            ],
            [
                'cpf' => '477.260.666-30',
                'name' => 'Slade',
                'lastname' => 'Wilson',
                'email' => 's.wilson@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 2
            ],
            [
                'cpf' => '949.035.857-39',
                'name' => 'Oliver',
                'lastname' => 'Queen',
                'email' => 'o.queen@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 4
            ],
            [
                'cpf' => '491.897.658-79',
                'name' => 'Jason',
                'lastname' => 'Todd',
                'email' => 'j.todd@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 4
            ],
            [
                'cpf' => '353.219.710-84',
                'name' => 'James',
                'lastname' => 'Gordon',
                'email' => 'j.gordon@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 5
            ],
            [
                'cpf' => '253.239.438-01',
                'name' => 'Renee',
                'lastname' => 'Montoya',
                'email' => 'r.montoya@gmail.com',
                'password' => '$2y$12$Z6r2pdeWuKkevVKnqVrLa.xHaF8THkNK8tgSZ29gKwajDltzuzSMO',
                'user_role_id' => 4
            ]
        ];

        foreach($users as $u) {
            User::create($u);
        }
        
    }
}
