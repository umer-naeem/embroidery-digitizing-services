<?php

namespace Tests\Feature;

use App\Mail\ContactSubmissionReceivedMail;
use App\Mail\OrderConfirmationMail;
use App\Models\ContactSubmission;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmbroiderySiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Professional Embroidery Digitizing Services');
    }

    public function test_contact_form_submission_is_saved_and_emailed(): void
    {
        Storage::fake();
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
            'message' => 'Please review my logo for cap digitizing.',
            'attachment' => UploadedFile::fake()->create('logo.pdf', 200, 'application/pdf'),
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('contact_submissions', 1);
        $this->assertDatabaseHas('contact_submissions', [
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
        ]);

        Mail::assertSent(ContactSubmissionReceivedMail::class);
    }

    public function test_order_submission_creates_order_and_sends_confirmation(): void
    {
        Storage::fake();
        Mail::fake();

        $response = $this->post(route('order.store'), [
            'customer_name' => 'John Client',
            'email' => 'john@example.com',
            'phone' => '123456789',
            'service' => 'logo-digitizing',
            'turnaround' => 'standard',
            'instructions' => 'Please optimize this for left chest embroidery.',
            'design_file' => UploadedFile::fake()->create('design.dst', 200, 'application/octet-stream'),
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'John Client',
            'email' => 'john@example.com',
            'service' => 'logo-digitizing',
            'status' => 'pending',
        ]);

        Mail::assertSent(OrderConfirmationMail::class);
    }
}
