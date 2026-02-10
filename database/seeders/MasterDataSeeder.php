<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Species;
use App\Models\Breed;
use App\Models\Pets;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // --- 1. SEED SPECIES ---
        $kucing = Species::create(['name' => 'Kucing']);
        $anjing = Species::create(['name' => 'Anjing']);
        $kelinci = Species::create(['name' => 'Kelinci']);

        // --- 2. SEED BREEDS ---
        // Breeds untuk Kucing
        $persia = Breed::create(['species_id' => $kucing->id, 'name' => 'Persia']);
        $anggora = Breed::create(['species_id' => $kucing->id, 'name' => 'Anggora']);
        
        // Breed untuk Anjing
        $golden = Breed::create(['species_id' => $anjing->id, 'name' => 'Golden Retriever']);
        
        // Breed untuk Kelinci
        $holland = Breed::create(['species_id' => $kelinci->id, 'name' => 'Holland Lop']);

        // --- 3. SEED PETS ---
        Pets::create([
            'name' => 'Mochi',
            'species_id' => $kucing->id,
            'breed_id' => $persia->id,
            'age' => 2,
            'gender' => 'betina',
            'description' => 'Kucing tenang, suka tidur di sofa.',
            'status' => 'tersedia'
        ]);

        Pets::create([
            'name' => 'Buddy',
            'species_id' => $anjing->id,
            'breed_id' => $golden->id,
            'age' => 4,
            'gender' => 'jantan',
            'description' => 'Anjing pintar, sudah terlatih sit dan stay.',
            'status' => 'tersedia'
        ]);

        Pets::create([
            'name' => 'Snowy',
            'species_id' => $kelinci->id,
            'breed_id' => $holland->id,
            'age' => 1,
            'gender' => 'betina',
            'description' => 'Kelinci kuping jatuh, sangat menggemaskan.',
            'status' => 'tersedia'
        ]);
    }
}