<?php

namespace Tests\Feature;

use App\Models\blogModel;
use App\Models\contactModel;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSearchTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Create and return an authenticated admin user.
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

    /**
     * Seed a blog category and return its ID.
     */
    private function seedCategory(string $name = 'General'): int
    {
        return DB::table('blog_category')->insertGetId(['name' => $name]);
    }

    // ─────────────────────────────────────────────
    // 1. Authentication required
    // ─────────────────────────────────────────────

    /** @test */
    public function admin_search_requires_authentication()
    {
        $response = $this->get(route('admin.search', ['q' => 'test']));

        $response->assertRedirect(route('login'));
    }

    // ─────────────────────────────────────────────
    // 2. Search page loads
    // ─────────────────────────────────────────────

    /** @test */
    public function admin_search_page_loads_without_query()
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.search'));

        $response->assertStatus(200);
        $response->assertSee('Search Results');
        $response->assertSee('Please enter a search keyword');
    }

    // ─────────────────────────────────────────────
    // 3. Search messages by sender name
    // ─────────────────────────────────────────────

    /** @test */
    public function admin_search_finds_messages_by_sender_name()
    {
        contactModel::create([
            'sender_name'  => 'Ahmad Fauzi',
            'sender_email' => 'ahmad@example.com',
            'subject'      => 'Inquiry',
            'address'      => 'Jakarta',
            'message'      => 'Hello there',
        ]);
        contactModel::create([
            'sender_name'  => 'Budi Santoso',
            'sender_email' => 'budi@example.com',
            'subject'      => 'Feedback',
            'address'      => 'Bandung',
            'message'      => 'Great work',
        ]);

        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.search', ['q' => 'Ahmad']));

        $response->assertStatus(200);
        $response->assertSee('Ahmad Fauzi');
        $response->assertDontSee('Budi Santoso');
    }

    // ─────────────────────────────────────────────
    // 4. Search messages by subject
    // ─────────────────────────────────────────────

    /** @test */
    public function admin_search_finds_messages_by_subject()
    {
        contactModel::create([
            'sender_name'  => 'User A',
            'sender_email' => 'a@example.com',
            'subject'      => 'Collaboration Request',
            'address'      => 'Surabaya',
            'message'      => 'Interested in collaboration',
        ]);
        contactModel::create([
            'sender_name'  => 'User B',
            'sender_email' => 'b@example.com',
            'subject'      => 'Bug Report',
            'address'      => 'Malang',
            'message'      => 'Found a bug',
        ]);

        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.search', ['q' => 'Collaboration']));

        $response->assertStatus(200);
        $response->assertSee('Collaboration Request');
        $response->assertDontSee('Bug Report');
    }

    // ─────────────────────────────────────────────
    // 5. Search blog posts by title
    // ─────────────────────────────────────────────

    /** @test */
    public function admin_search_finds_blog_posts_by_title()
    {
        $admin = $this->createAdminUser();
        $categoryId = $this->seedCategory();

        blogModel::create([
            'title'            => 'Panduan Laravel Testing',
            'category_id'      => $categoryId,
            'user_id'          => $admin->id,
            'post_description' => 'How to test Laravel apps.',
        ]);
        blogModel::create([
            'title'            => 'Resep Nasi Goreng',
            'category_id'      => $categoryId,
            'user_id'          => $admin->id,
            'post_description' => 'Cara membuat nasi goreng.',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.search', ['q' => 'Laravel']));

        $response->assertStatus(200);
        $response->assertSee('Panduan Laravel Testing');
        $response->assertDontSee('Resep Nasi Goreng');
    }

    // ─────────────────────────────────────────────
    // 6. Search with no results
    // ─────────────────────────────────────────────

    /** @test */
    public function admin_search_shows_empty_state_when_no_results()
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.search', ['q' => 'zznonexistentquery']));

        $response->assertStatus(200);
        $response->assertSee('No messages found');
        $response->assertSee('No blog posts found');
    }

    // ─────────────────────────────────────────────
    // 7. Search query displayed on page
    // ─────────────────────────────────────────────

    /** @test */
    public function admin_search_displays_query_on_results_page()
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.search', ['q' => 'TestKeyword']));

        $response->assertStatus(200);
        $response->assertSee('TestKeyword');
    }
}
