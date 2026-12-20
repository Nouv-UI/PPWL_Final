<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormAndQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_is_saved_and_job_is_dispatched(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Budi Penguji',
            'email' => 'budi@example.com',
            'subject' => 'Tanya Kolaborasi',
            'message' => 'Halo NouV, ini adalah pesan uji yang cukup panjang.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contacts', [
            'name' => 'Budi Penguji',
            'email' => 'budi@example.com',
            'is_read' => false,
        ]);
        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_contact_is_rejected(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contacts', 0);
        Queue::assertNothingPushed();
    }
}
