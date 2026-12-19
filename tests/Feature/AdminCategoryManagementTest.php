<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_view_category_page(): void
    {
        Category::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertViewHas('categories');
    }

    public function test_admin_can_delete_unused_category(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_used_by_product_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category' => $category->code]);

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_guest_cannot_delete_category(): void
    {
        $category = Category::factory()->create();

        $this->delete(route('admin.categories.destroy', $category->id))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
