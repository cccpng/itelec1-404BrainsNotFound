<?php

namespace Database\Seeders;

use App\Models\EquipmentCategory;
use Illuminate\Database\Seeder;

class EquipmentCategorySeeder extends Seeder
{
    /**
     * Seed the CCS laboratory equipment categories.
     */
    public function run(): void
    {
        $categories = [
            'Projectors',
            'HDMI & VGA Cables',
            'Extension Cords',
            'Activity Kits',
        ];

        foreach ($categories as $name) {
            EquipmentCategory::firstOrCreate(['name' => $name]);
        }
    }
}
