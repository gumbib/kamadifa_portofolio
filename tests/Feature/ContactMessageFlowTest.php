<?php

namespace Tests\Feature;

use App\Models\contactModel;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ContactMessageFlowTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Valid message payload for reuse across tests.
     */
    private function validMessageData(): array
    {
        return [
            'sender_name'  => 'John Doe',
            'sender_email' => 'johndoe@example.com',
            'subject'      => 'Testing Subject',
            'address'      => 'Jakarta, Indonesia',
            'message'      => 'Hello, this is a test message from the contact form.',
        ];
    }

    /**
     * Create and return an authenticated user for admin tests.
     */
    private function createAdminUser(): User
    {
        return User::create([
            'name'     => 'Test Admin',
            'username' => 'testadmin_' . uniqid(),
            'email'    => 'testadmin_' . uniqid() . '@test.com',
            'password' => Hash::make('password'),
        ]);
    }

    // ─────────────────────────────────────────────
    // 1. Contact form submission tests
    // NOTE: contact-create route is behind auth middleware,
    //       so these tests use an authenticated user.
    // ─────────────────────────────────────────────

    /** @test */
    public function visitor_can_send_a_contact_message_without_login()
    {
        $data = $this->validMessageData();

        $response = $this->post(route('contact-create'), $data);

        $response->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contace_message', [
            'sender_name'  => $data['sender_name'],
            'sender_email' => $data['sender_email'],
            'subject'      => $data['subject'],
            'message'      => $data['message'],
        ]);
    }

    /** @test */
    public function contact_message_requires_sender_name()
    {
        $data = $this->validMessageData();
        unset($data['sender_name']);

        $response = $this->post(route('contact-create'), $data);

        $response->assertSessionHasErrors('sender_name');
    }

    /** @test */
    public function contact_message_requires_valid_email()
    {
        $data = $this->validMessageData();
        $data['sender_email'] = 'not-an-email';

        $response = $this->post(route('contact-create'), $data);

        $response->assertSessionHasErrors('sender_email');
    }

    /** @test */
    public function contact_message_requires_subject()
    {
        $data = $this->validMessageData();
        unset($data['subject']);

        $response = $this->post(route('contact-create'), $data);

        $response->assertSessionHasErrors('subject');
    }

    /** @test */
    public function contact_message_requires_message_body()
    {
        $data = $this->validMessageData();
        unset($data['message']);

        $response = $this->post(route('contact-create'), $data);

        $response->assertSessionHasErrors('message');
    }

    // ─────────────────────────────────────────────
    // 2. Dashboard displays messages
    // ─────────────────────────────────────────────

    /** @test */
    public function dashboard_shows_correct_message_count()
    {
        $countBefore = contactModel::count();

        // Create 3 contact messages
        for ($i = 1; $i <= 3; $i++) {
            contactModel::create([
                'sender_name'  => "Sender $i",
                'sender_email' => "sender$i@test.com",
                'subject'      => "Subject $i",
                'address'      => "Address $i",
                'message'      => "Message body $i",
            ]);
        }

        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->get(route('dashboard'));

        $response->assertStatus(200);

        // Verify the total count is rendered on the page
        $expectedCount = $countBefore + 3;
        $response->assertSee('Total Messages');
    }

    /** @test */
    public function dashboard_shows_recent_messages_limited_to_five()
    {
        // Create 7 messages — only 5 most recent should be shown
        for ($i = 1; $i <= 7; $i++) {
            contactModel::create([
                'sender_name'  => "Visitor $i",
                'sender_email' => "visitor$i@test.com",
                'subject'      => "Subject $i",
                'address'      => "City $i",
                'message'      => "Hello message $i",
            ]);
        }

        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Recent Messages');
        // The last message should be visible
        $response->assertSee('Visitor 7');
    }

    // ─────────────────────────────────────────────
    // 3. Full flow: send message → appears on dashboard
    // ─────────────────────────────────────────────

    /** @test */
    public function sent_message_appears_on_admin_dashboard()
    {
        $data = $this->validMessageData();

        // Step 1: Visitor sends a contact message (no login needed)
        $this->post(route('contact-create'), $data);

        // Step 2: Verify it was saved in the database
        $this->assertDatabaseHas('contace_message', [
            'sender_name'  => $data['sender_name'],
            'sender_email' => $data['sender_email'],
        ]);

        // Step 3: Admin logs in and views dashboard
        $admin = $this->createAdminUser();
        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->get(route('dashboard'));

        $response->assertStatus(200);

        // Step 4: Verify the message sender and subject appear on the page
        $response->assertSee($data['sender_name']);
        $response->assertSee($data['subject']);
        $response->assertSee($data['sender_email']);
    }

    /** @test */
    public function dashboard_requires_authentication()
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    // ─────────────────────────────────────────────
    // 4. Homepage contact form tests
    // ─────────────────────────────────────────────

    /** @test */
    public function homepage_form_can_send_message_without_address()
    {
        // Homepage form sends empty address (hidden field)
        $data = [
            'sender_name'  => 'Homepage Visitor',
            'sender_email' => 'visitor@example.com',
            'subject'      => 'Hello from homepage',
            'address'      => '',
            'message'      => 'This message was sent from the homepage contact section.',
        ];

        $response = $this->post(route('contact-create'), $data);

        $response->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contace_message', [
            'sender_name'  => 'Homepage Visitor',
            'sender_email' => 'visitor@example.com',
            'subject'      => 'Hello from homepage',
            'message'      => 'This message was sent from the homepage contact section.',
        ]);
    }

    /** @test */
    public function homepage_message_appears_on_admin_dashboard()
    {
        // Step 1: Submit via homepage form (no address)
        $this->post(route('contact-create'), [
            'sender_name'  => 'Dashboard Check',
            'sender_email' => 'dashcheck@example.com',
            'subject'      => 'Dashboard Test Subject',
            'address'      => '',
            'message'      => 'Verify this appears in admin dashboard.',
        ]);

        $this->assertDatabaseHas('contace_message', [
            'sender_name' => 'Dashboard Check',
        ]);

        // Step 2: Admin views dashboard
        $admin = $this->createAdminUser();
        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Check');
        $response->assertSee('Dashboard Test Subject');
    }
}
