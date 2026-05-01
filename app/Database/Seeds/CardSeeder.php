<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CardSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Pikachu VMAX',
                'rarity' => 'Ultra Rare',
                'status' => 'wishlist',
                'image' => null,
            ],
            [
                'name' => 'Charizard ex',
                'rarity' => 'Secret Rare',
                'status' => 'owned',
                'image' => null,
            ],
            [
                'name' => 'Mewtwo VSTAR',
                'rarity' => 'Holo Rare',
                'status' => 'wishlist',
                'image' => null,
            ],
            [
                'name' => 'Gardevoir ex',
                'rarity' => 'Rare',
                'status' => 'owned',
                'image' => null,
            ],
            [
                'name' => 'Snorlax',
                'rarity' => 'Uncommon',
                'status' => 'wishlist',
                'image' => null,
            ],
        ];

        $this->db->table('cards')->insertBatch($data);
    }
}
