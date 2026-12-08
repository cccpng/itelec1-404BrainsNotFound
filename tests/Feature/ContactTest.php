<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_form_is_rejected(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.store'), []);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_short_message_is_rejected(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Hector Mercado',
            'email' => 'hector@ccs.edu.ph',
            'message' => 'short',
        ]);

        $response->assertSessionHasErrors(['message']);
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_valid_message_is_saved(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Hector Mercado',
            'email' => 'hector@ccs.edu.ph',
            'message' => 'I would like to ask about borrowing a projector.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'hector@ccs.edu.ph']);
    }
}
