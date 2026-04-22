<?php

namespace Tests\Feature;

use App\Models\blogModel;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BlogSearchTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Create an admin user for tests that need authentication.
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

    /**
     * Create a blog post and return the model.
     */
    private function createBlog(array $overrides = []): blogModel
    {
        $admin = User::first() ?? $this->createAdminUser();
        $categoryId = DB::table('blog_category')->value('id') ?? $this->seedCategory();

        return blogModel::create(array_merge([
            'title'            => 'Default Blog Title',
            'category_id'      => $categoryId,
            'user_id'          => $admin->id,
            'post_description' => 'Default blog post description content.',
        ], $overrides));
    }

    // ─────────────────────────────────────────────
    // 1. Blog page loads without search query
    // ─────────────────────────────────────────────

    /** @test */
    public function blog_page_loads_successfully_without_query()
    {
        $response = $this->get(route('blog.list'));

        $response->assertStatus(200);
        $response->assertSee('Artikel Terbaru');
    }

    /** @test */
    public function blog_page_shows_all_posts_without_query()
    {
        $blog1 = $this->createBlog(['title' => 'Laravel Basics']);
        $blog2 = $this->createBlog(['title' => 'PHP Advanced Tips']);

        $response = $this->get(route('blog.list'));

        $response->assertStatus(200);
        $response->assertSee('Laravel Basics');
        $response->assertSee('PHP Advanced Tips');
    }

    // ─────────────────────────────────────────────
    // 2. Search by title
    // ─────────────────────────────────────────────

    /** @test */
    public function search_filters_blogs_by_title()
    {
        $match   = $this->createBlog(['title' => 'Belajar Laravel Framework']);
        $noMatch = $this->createBlog(['title' => 'Resep Masakan Nusantara']);

        $response = $this->get(route('blog.list', ['q' => 'Laravel']));

        $response->assertStatus(200);
        $response->assertSee('Belajar Laravel Framework');
        $response->assertDontSee('Resep Masakan Nusantara');
    }

    // ─────────────────────────────────────────────
    // 3. Search by description
    // ─────────────────────────────────────────────

    /** @test */
    public function search_filters_blogs_by_description()
    {
        $match = $this->createBlog([
            'title'            => 'Tutorial A',
            'post_description' => 'Panduan lengkap menggunakan Eloquent ORM',
        ]);
        $noMatch = $this->createBlog([
            'title'            => 'Tutorial B',
            'post_description' => 'Cara memasak rendang padang',
        ]);

        $response = $this->get(route('blog.list', ['q' => 'Eloquent']));

        $response->assertStatus(200);
        $response->assertSee('Tutorial A');
        $response->assertDontSee('Tutorial B');
    }

    // ─────────────────────────────────────────────
    // 4. Search with no results
    // ─────────────────────────────────────────────

    /** @test */
    public function search_with_no_matching_results_shows_empty_state()
    {
        $this->createBlog(['title' => 'Existing Post']);

        $response = $this->get(route('blog.list', ['q' => 'xyznonexistent']));

        $response->assertStatus(200);
        $response->assertDontSee('Existing Post');
        $response->assertSee('Belum ada artikel yang diposting.');
    }

    // ─────────────────────────────────────────────
    // 5. Search query is preserved in the form input
    // ─────────────────────────────────────────────

    /** @test */
    public function search_query_is_preserved_in_form_input()
    {
        $response = $this->get(route('blog.list', ['q' => 'Laravel']));

        $response->assertStatus(200);
        $response->assertSee('value="Laravel"', false);
    }
}
