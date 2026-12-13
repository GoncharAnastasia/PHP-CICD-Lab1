<?php

namespace Tests\Feature;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_creates_product_and_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/products', [
            'name' => 'Test Product',
            'sku' => 'LAB9-API-001',
            'category_id' => $category->id,
            'price' => 1000,
            'stock' => 10,
            'is_active' => true,
        ])->assertCreated();

        $this->assertDatabaseHas('products', [
            'sku' => 'LAB9-API-001',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        Queue::assertPushed(SendProductCreatedNotificationJob::class);
    }

    public function test_web_creates_product_and_dispatches_job(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user)->post('/catalog/products', [
            'name' => 'Web Product',
            'sku' => 'LAB9-WEB-001',
            'category_id' => $category->id,
            'price' => 1000,
            'stock' => 10,
            'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', [
            'sku' => 'LAB9-WEB-001',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        Queue::assertPushed(SendProductCreatedNotificationJob::class);
    }
}
