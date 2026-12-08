<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function makeItem(string $category, string $name): Equipment
    {
        $cat = EquipmentCategory::firstOrCreate(['name' => $category]);

        return Equipment::create([
            'category_id' => $cat->id,
            'name' => $name,
            'description' => $name . ' description',
            'quantity_on_hand' => 5,
        ]);
    }

    public function test_search_shows_only_matching_items(): void
    {
        $this->makeItem('Projectors', 'Epson Classroom Unit');
        $this->makeItem('HDMI & VGA Cables', 'Braided HDMI Lead');

        $response = $this->get(route('catalog', ['q' => 'HDMI']));

        $response->assertOk();
        $response->assertSee('Braided HDMI Lead');
        $response->assertDontSee('Epson Classroom Unit');
    }

    public function test_category_filter_shows_only_that_category(): void
    {
        $projector = $this->makeItem('Projectors', 'Epson Classroom Unit');
        $this->makeItem('Activity Kits', 'Arduino Learning Set');

        $response = $this->get(route('catalog', ['category' => $projector->category_id]));

        $response->assertOk();
        $response->assertSee('Epson Classroom Unit');
        $response->assertDontSee('Arduino Learning Set');
    }

    public function test_no_match_shows_message(): void
    {
        $this->makeItem('Projectors', 'Epson Classroom Unit');

        $response = $this->get(route('catalog', ['q' => 'zzzz']));

        $response->assertOk();
        $response->assertSee('No equipment matched your search.');
    }
}
