<?php

namespace MUCRM\database\seeders;

use MUCRM\engine\database\seeders\seeder;

/**
 * Seeder principal: o php mucrm db:seed roda este, e ele chama os outros, na ordem.
 *
 *   php mucrm make:seeder brand       cria database/seeders/brand_seeder.php
 *   php mucrm db:seed                 roda este seeder
 *   php mucrm migrate:refresh --seed  recria as tabelas e popula de novo
 */
class database_seeder extends seeder
{
    public function run(): void
    {
        $this->call([
            // brand_seeder::class,
        ]);
    }
}
