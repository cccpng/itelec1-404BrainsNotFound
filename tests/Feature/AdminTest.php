<?php

namespace Tests\Feature;

use App\Models\BorrowRequest;
use App\Models\BorrowRequestItem;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function makeEquipment(string $name = 'Test Projector', int $qty = 5): Equipment
    {
        $cat = EquipmentCategory::firstOrCreate(['name' => 'Projectors']);

        return Equipment::create([
            'category_id' => $cat->id, 'name' => $name,
            'description' => 'desc', 'quantity_on_hand' => $qty,
        ]);
    }

    private function makeRequest(Equipment $e): BorrowRequest
    {
        $r = BorrowRequest::create([
            'reference_no' => 'CCS-20261206-TEST', 'borrower_name' => 'Jane', 'student_no' => '1',
            'email' => 'j@x.com', 'purpose' => 'Demo purpose', 'date_needed' => now()->toDateString(),
            'return_date' => now()->addDay()->toDateString(), 'status' => 'Pending',
        ]);
        BorrowRequestItem::create(['borrow_request_id' => $r->id, 'equipment_id' => $e->id, 'quantity' => 1]);

        return $r;
    }

    public function test_admin_pages_load(): void
    {
        $e = $this->makeEquipment();
        $this->get('/admin')->assertRedirect('/admin/equipment');
        $this->get(route('admin.equipment.index'))->assertOk()->assertSee('Test Projector');
        $this->get(route('admin.equipment.create'))->assertOk();
        $this->get(route('admin.equipment.edit', $e))->assertOk();
        $this->get(route('admin.requests.index'))->assertOk();
    }

    public function test_create_equipment_validates_and_saves(): void
    {
        $cat = EquipmentCategory::create(['name' => 'Cables']);

        $this->from(route('admin.equipment.create'))
            ->post(route('admin.equipment.store'), ['name' => '', 'category_id' => 999, 'quantity_on_hand' => -1])
            ->assertRedirect(route('admin.equipment.create'))
            ->assertSessionHasErrors(['name', 'category_id', 'quantity_on_hand']);
        $this->assertSame(0, Equipment::count());

        $this->post(route('admin.equipment.store'), [
            'category_id' => $cat->id, 'name' => 'HDMI Cable', 'description' => 'x', 'quantity_on_hand' => 7,
        ])->assertRedirect(route('admin.equipment.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('equipment', ['name' => 'HDMI Cable', 'quantity_on_hand' => 7]);
    }

    public function test_update_equipment(): void
    {
        $e = $this->makeEquipment();

        $this->put(route('admin.equipment.update', $e), [
            'category_id' => $e->category_id, 'name' => 'Renamed', 'description' => '', 'quantity_on_hand' => 9,
        ])->assertRedirect(route('admin.equipment.index'));

        $this->assertDatabaseHas('equipment', ['id' => $e->id, 'name' => 'Renamed', 'quantity_on_hand' => 9]);

        $this->put(route('admin.equipment.update', $e), ['name' => ''])->assertSessionHasErrors('name');
    }

    public function test_delete_uses_form_with_confirm_and_deletes(): void
    {
        $e = $this->makeEquipment();

        $html = $this->get(route('admin.equipment.index'))->getContent();
        $this->assertStringContainsString('name="_method" value="DELETE"', $html);
        $this->assertStringContainsString('onsubmit="return confirm(', $html);

        // A plain GET link to the delete URL must not work.
        $this->get(route('admin.equipment.destroy', $e))->assertStatus(405);

        $this->delete(route('admin.equipment.destroy', $e))->assertRedirect(route('admin.equipment.index'));
        $this->assertDatabaseMissing('equipment', ['id' => $e->id]);
    }

    public function test_cannot_delete_equipment_used_in_requests(): void
    {
        $e = $this->makeEquipment();
        $this->makeRequest($e);

        $this->delete(route('admin.equipment.destroy', $e))->assertSessionHas('error');
        $this->assertDatabaseHas('equipment', ['id' => $e->id]);
    }

    public function test_update_request_status(): void
    {
        $r = $this->makeRequest($this->makeEquipment());

        foreach (['Ready', 'Completed', 'Pending'] as $status) {
            $this->patch(route('admin.requests.status', $r), ['status' => $status])->assertSessionHas('success');
            $this->assertSame($status, $r->fresh()->status);
        }

        $this->patch(route('admin.requests.status', $r), ['status' => 'Bogus'])->assertSessionHasErrors('status');
        $this->assertSame('Pending', $r->fresh()->status);

        $this->get(route('admin.requests.show', $r))->assertOk()->assertSee('CCS-20261206-TEST');
    }

    public function test_api_catalog_returns_json_from_database(): void
    {
        $this->makeEquipment('Alpha Projector', 3);

        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Alpha Projector')
            ->assertJsonPath('data.0.quantity_on_hand', 3)
            ->assertJsonPath('data.0.category.name', 'Projectors');
    }
}
