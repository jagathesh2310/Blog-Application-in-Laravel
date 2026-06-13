<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_guest_can_view_categories()
    {
        Category::factory(3)->create();

        $response = $this->get(route('front-panel.categories.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_create_category()
    {
        $this->actingAs($this->admin);

        $data = [
            'name' => 'Test Category',
            'description' => 'A test category',
        ];

        $response = $this->post(route('back-panel.categories.store'), $data);

        $this->assertDatabaseHas('categories', [
            'name' => 'Test Category',
        ]);
    }

    public function test_admin_can_update_category()
    {
        $this->actingAs($this->admin);

        $category = Category::factory()->create();

        $data = [
            'name' => 'Updated Category',
            'description' => 'Updated description',
        ];

        $response = $this->patch(route('back-panel.categories.update', $category), $data);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
        ]);
    }

    public function test_admin_can_delete_category()
    {
        $this->actingAs($this->admin);

        $category = Category::factory()->create();

        $response = $this->delete(route('back-panel.categories.destroy', $category));

        $this->assertSoftDeleted('categories', ['id' => $category->id]);
    }

    public function test_non_admin_cannot_create_category()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'name' => 'Unauthorized Category',
        ];

        $this->post(route('back-panel.categories.store'), $data);

        $this->assertDatabaseMissing('categories', [
            'name' => 'Unauthorized Category',
        ]);
    }
}
