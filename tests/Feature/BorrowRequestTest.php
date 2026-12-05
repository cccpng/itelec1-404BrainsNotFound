<?php

namespace Tests\Feature;

use App\Models\BorrowRequest;
use App\Models\BorrowRequestItem;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowRequestTest extends TestCase
{
    use RefreshDatabase;

    private function createEquipmentItem(string $categoryName, string $equipmentName, int $quantity): Equipment
    {
        $category = EquipmentCategory::firstOrCreate(['name' => $categoryName]);

        return Equipment::create([
            'category_id'      => $category->id,
            'name'             => $equipmentName,
            'description'      => "{$equipmentName} description",
            'quantity_on_hand' => $quantity,
        ]);
    }

    public function test_validation_failure_preserves_old_input_and_saves_nothing(): void
    {
        $projector = $this->createEquipmentItem('Projectors', 'Epson EB-X51 XGA Projector', 4);

        $response = $this->from(route('borrow.create'))->post(route('borrow.store'), [
            'borrower_name' => '',
            'student_no'    => '2024-00123',
            'email'         => 'not-an-email',
            'purpose'       => 'Capstone defense presentation',
            'date_needed'   => now()->addDays(2)->toDateString(),
            'return_date'   => now()->addDay()->toDateString(),
            'items'         => [
                ['equipment_id' => $projector->id, 'quantity' => 1],
            ],
        ]);

        $response->assertRedirect(route('borrow.create'));
        $response->assertSessionHasErrors(['borrower_name', 'email', 'return_date']);

        $this->assertSame('2024-00123', session()->getOldInput('student_no'));
        $this->assertSame('Capstone defense presentation', session()->getOldInput('purpose'));
        $this->assertEquals($projector->id, session()->getOldInput('items.0.equipment_id'));

        $this->assertSame(0, BorrowRequest::count());
        $this->assertSame(0, BorrowRequestItem::count());
        $this->assertSame(4, $projector->fresh()->quantity_on_hand);
    }

    public function test_successful_borrow_request_saves_items_decrements_stock_and_sets_session(): void
    {
        $projector = $this->createEquipmentItem('Projectors', 'Epson EB-X51 XGA Projector', 4);
        $hdmi = $this->createEquipmentItem('HDMI & VGA Cables', 'HDMI 2.0 Braided Cable (5m)', 12);

        $dateNeeded = now()->addDay()->toDateString();
        $returnDate = now()->addDays(2)->toDateString();

        $response = $this->post(route('borrow.store'), [
            'borrower_name' => 'Paulo Christian Ugbinar',
            'student_no'    => '2024-00404',
            'email'         => 'paulo@ccs.edu.ph',
            'purpose'       => 'IT ELEC 1 system demonstration',
            'date_needed'   => $dateNeeded,
            'return_date'   => $returnDate,
            'items'         => [
                ['equipment_id' => $projector->id, 'quantity' => 2],
                ['equipment_id' => $hdmi->id, 'quantity' => 3],
            ],
        ]);

        $borrowRequest = BorrowRequest::first();
        $this->assertNotNull($borrowRequest);
        $this->assertSame('Pending', $borrowRequest->status);
        $this->assertMatchesRegularExpression('/^CCS-\d{8}-[A-Z0-9]{4}$/', $borrowRequest->reference_no);

        $response->assertRedirect(route('borrow.status', $borrowRequest->reference_no));
        $response->assertSessionHas('success');
        $response->assertSessionHas('last_reference_no', $borrowRequest->reference_no);
        $this->assertSame('Paulo Christian Ugbinar', session('last_borrower_name'));

        $this->assertSame(2, BorrowRequestItem::count());
        $this->assertSame(2, $projector->fresh()->quantity_on_hand);
        $this->assertSame(9, $hdmi->fresh()->quantity_on_hand);

        // Revisiting /borrow in the same session pre-fills borrower name and shows last_reference_no link.
        $createResponse = $this->get(route('borrow.create'));
        $createResponse->assertOk();
        $createResponse->assertSee('Paulo Christian Ugbinar');
        $createResponse->assertSee($borrowRequest->reference_no);
    }

    public function test_insufficient_stock_rolls_back_entire_transaction(): void
    {
        $cable = $this->createEquipmentItem('HDMI & VGA Cables', 'HDMI 2.0 Braided Cable (5m)', 10);
        $projector = $this->createEquipmentItem('Projectors', 'Epson EB-X51 XGA Projector', 2);

        $response = $this->from(route('borrow.create'))->post(route('borrow.store'), [
            'borrower_name' => 'Khmyr Clarito',
            'student_no'    => '2024-00555',
            'email'         => 'khmyr@ccs.edu.ph',
            'purpose'       => 'Lab workshop setup',
            'date_needed'   => now()->addDay()->toDateString(),
            'return_date'   => now()->addDays(2)->toDateString(),
            'items'         => [
                ['equipment_id' => $cable->id, 'quantity' => 2],
                ['equipment_id' => $projector->id, 'quantity' => 5],
            ],
        ]);

        $response->assertRedirect(route('borrow.create'));
        $response->assertSessionHas('error');
        $this->assertSame('Khmyr Clarito', session()->getOldInput('borrower_name'));

        $this->assertSame(0, BorrowRequest::count());
        $this->assertSame(0, BorrowRequestItem::count());
        $this->assertSame(10, $cable->fresh()->quantity_on_hand);
        $this->assertSame(2, $projector->fresh()->quantity_on_hand);
    }

    public function test_forced_failure_inside_transaction_rolls_back_all_tables(): void
    {
        $projector = $this->createEquipmentItem('Projectors', 'BenQ MS560 Business Projector', 3);

        BorrowRequestItem::creating(function () {
            throw new \RuntimeException('Simulated failure during item insert');
        });

        try {
            $response = $this->from(route('borrow.create'))->post(route('borrow.store'), [
                'borrower_name' => 'Athena Claire Lagula',
                'student_no'    => '2024-00777',
                'email'         => 'athena@ccs.edu.ph',
                'purpose'       => 'Lecture hall presentation',
                'date_needed'   => now()->addDay()->toDateString(),
                'return_date'   => now()->addDays(2)->toDateString(),
                'items'         => [
                    ['equipment_id' => $projector->id, 'quantity' => 1],
                ],
            ]);
        } finally {
            BorrowRequestItem::flushEventListeners();
        }

        $response->assertRedirect(route('borrow.create'));
        $response->assertSessionHas('error', 'Simulated failure during item insert');

        $this->assertSame(0, BorrowRequest::count());
        $this->assertSame(0, BorrowRequestItem::count());
        $this->assertSame(3, $projector->fresh()->quantity_on_hand);
    }

    public function test_status_page_displays_saved_request_and_handles_unknown_reference(): void
    {
        $kit = $this->createEquipmentItem('Activity Kits', 'Arduino Uno R3 Starter Kit', 15);

        $this->post(route('borrow.store'), [
            'borrower_name' => 'Hector Louisse Marcus Mercado',
            'student_no'    => '2024-00999',
            'email'         => 'hector@ccs.edu.ph',
            'purpose'       => 'Embedded systems lab activity',
            'date_needed'   => now()->addDay()->toDateString(),
            'return_date'   => now()->addDays(3)->toDateString(),
            'items'         => [
                ['equipment_id' => $kit->id, 'quantity' => 4],
            ],
        ]);

        $borrowRequest = BorrowRequest::firstOrFail();

        $statusResponse = $this->get(route('borrow.status', $borrowRequest->reference_no));
        $statusResponse->assertOk();
        $statusResponse->assertSee($borrowRequest->reference_no);
        $statusResponse->assertSee('Pending');
        $statusResponse->assertSee('Hector Louisse Marcus Mercado');
        $statusResponse->assertSee('Arduino Uno R3 Starter Kit');
        $statusResponse->assertSee('Activity Kits');
        $statusResponse->assertSee('4');

        $missingResponse = $this->get(route('borrow.status', ['reference_no' => 'CCS-00000000-NONE']));
        $missingResponse->assertOk();
        $missingResponse->assertSee('No borrow request found for reference number');
    }

    public function test_existing_m3_public_routes_still_return_http_200(): void
    {
        $this->createEquipmentItem('Extension Cords', 'Omni 4-Gang Surge Protector Extension Cord (5m)', 10);

        $this->get(route('home'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('catalog'))->assertOk();
        $this->get(route('contact'))->assertOk();
    }
}
