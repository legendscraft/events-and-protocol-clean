<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApprovalNotifications;
use App\Models\User;
use App\Models\Event;
use App\Models\Department;

class EmailTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that an approval email is sent.
     *
     * @return void
     */
    public function testApprovalEmailIsSent()
    {
        // Fake the mail sending
        Mail::fake();

        // Create a user
        $user = User::factory()->create([
            'username' => 'johndoe',
            'other_names' => 'John',
            'last_name' => 'Doe',
            'email' => 'johndoe@example.com'
        ]);

        // Create an event
        $event = Event::factory()->create([
            'user_id' => $user->id,
            'title' => 'Sample Event',
            'event_department' => 48 // Assuming department ID is 1
        ]);

        // Create a department
        $department = Department::factory()->create([
            'id' => 48,
            'dept_id' => 212,
            'dept_abbr' => 'Custom',
            'dept_name' => 'Custom Solutions (SBS)',
            'active' => true,
            'created_by' => $user->id
        ]);

        // Mock the department details from the external API
        $departmentDetails = (object) [
            'hodUsername' => $user->username
        ];

        // Assuming this function call triggers the email sending
        // Replace '/your-route-to-trigger-email' with the actual route or method
        $response = $this->actingAs($user)->call('GET', '/your-route-to-trigger-email', [
            'eventId' => $event->id,
        ]);

        // Assert that an email was sent
        Mail::assertSent(ApprovalNotifications::class, function ($mail) use ($user, $event) {
            return $mail->hasTo($user->email) &&
                $mail->viewData['event_name'] === $event->title &&
                $mail->viewData['name'] === $user->other_names . ' ' . $user->last_name;
        });

        // Assert the response status
        $response->assertStatus(200);
    }
}
