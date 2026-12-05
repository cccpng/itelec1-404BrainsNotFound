<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Seed 12 realistic CCS laboratory equipment records.
     */
    public function run(): void
    {
        $items = [
            [
                'category' => 'Projectors',
                'name' => 'Epson EB-X51 XGA Projector',
                'description' => '3,800-lumen 3LCD classroom projector with HDMI and VGA inputs plus carrying case.',
                'quantity_on_hand' => 4,
            ],
            [
                'category' => 'Projectors',
                'name' => 'BenQ MS560 Business Projector',
                'description' => '4,000-lumen SVGA lecture hall projector with dual HDMI ports and remote control.',
                'quantity_on_hand' => 3,
            ],
            [
                'category' => 'Projectors',
                'name' => 'Portable Tripod Projection Screen (70-inch)',
                'description' => 'Foldable matte-white tripod screen for temporary classroom and lab presentations.',
                'quantity_on_hand' => 2,
            ],
            [
                'category' => 'HDMI & VGA Cables',
                'name' => 'HDMI 2.0 Braided Cable (5m)',
                'description' => '5-meter high-speed HDMI cable supporting 4K display output for lab projectors and monitors.',
                'quantity_on_hand' => 12,
            ],
            [
                'category' => 'HDMI & VGA Cables',
                'name' => 'VGA Male-to-Male Display Cable (3m)',
                'description' => '3-meter shielded 15-pin VGA monitor cable with thumbscrews for legacy desktops and projectors.',
                'quantity_on_hand' => 10,
            ],
            [
                'category' => 'HDMI & VGA Cables',
                'name' => 'USB-C to HDMI Multiport Adapter',
                'description' => 'USB-C dongle with HDMI output and USB-A pass-through for modern student laptops.',
                'quantity_on_hand' => 8,
            ],
            [
                'category' => 'Extension Cords',
                'name' => 'Omni 4-Gang Surge Protector Extension Cord (5m)',
                'description' => '4-socket universal surge-protected extension cord with individual switch and 5m cable.',
                'quantity_on_hand' => 10,
            ],
            [
                'category' => 'Extension Cords',
                'name' => 'Heavy-Duty 6-Outlet Power Strip (3m)',
                'description' => '6-outlet grounded power strip with overload circuit breaker for lab workstations.',
                'quantity_on_hand' => 6,
            ],
            [
                'category' => 'Extension Cords',
                'name' => 'Universal 3-Prong Power Extension Reel (10m)',
                'description' => '10-meter heavy-duty cable reel with 4 outlets for laboratory events and defense rooms.',
                'quantity_on_hand' => 4,
            ],
            [
                'category' => 'Activity Kits',
                'name' => 'Arduino Uno R3 Starter Kit',
                'description' => 'Microcontroller kit containing Arduino Uno R3, breadboard, jumper wires, LEDs, and sensors.',
                'quantity_on_hand' => 15,
            ],
            [
                'category' => 'Activity Kits',
                'name' => 'Cisco Ethernet Crimping & LAN Tester Kit',
                'description' => 'Networking lab kit with RJ45 crimper, cable tester, punch-down tool, and spare connectors.',
                'quantity_on_hand' => 6,
            ],
            [
                'category' => 'Activity Kits',
                'name' => 'Raspberry Pi 4 Lab Experiment Kit',
                'description' => 'Raspberry Pi 4 Model B (4GB) with microSD card, power supply, micro-HDMI cable, and GPIO kit.',
                'quantity_on_hand' => 5,
            ],
        ];

        foreach ($items as $item) {
            $category = EquipmentCategory::firstOrCreate([
                'name' => $item['category'],
            ]);

            Equipment::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                ],
                [
                    'description' => $item['description'],
                    'quantity_on_hand' => $item['quantity_on_hand'],
                ]
            );
        }
    }
}
