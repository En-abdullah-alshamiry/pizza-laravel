<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Pizza;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PizzaOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_from_protected_routes(): void
    {
        $this->get('/menu')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->post('/orders', ['pizza_id' => 1, 'quantity' => 1])->assertRedirect('/login');
    }

    public function test_customer_can_place_valid_order_and_invalid_quantities_are_rejected(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $pizza = Pizza::factory()->create(['name' => 'Margherita', 'price' => 1200]);

        $this->actingAs($customer)
            ->post('/orders', ['pizza_id' => $pizza->id, 'quantity' => 0])
            ->assertSessionHasErrors('quantity');

        $this->actingAs($customer)
            ->post('/orders', ['pizza_id' => $pizza->id, 'quantity' => 999])
            ->assertSessionHasErrors('quantity');

        $this->actingAs($customer)
            ->post('/orders', ['pizza_id' => 999999, 'quantity' => 1])
            ->assertSessionHasErrors('pizza_id');

        $this->actingAs($customer)
            ->post('/orders', ['pizza_id' => $pizza->id, 'quantity' => 2])
            ->assertRedirect(route('dashboard.customer'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'pizza_id' => $pizza->id,
            'quantity' => 2,
            'status' => 'pending',
        ]);
    }

    public function test_customer_cannot_view_other_customers_orders(): void
    {
        $customerA = User::factory()->create(['role' => 'customer']);
        $customerB = User::factory()->create(['role' => 'customer']);
        $pizza = Pizza::factory()->create(['name' => 'Pepperoni', 'price' => 1500]);

        $orderA = Order::create([
            'user_id' => $customerA->id,
            'pizza_id' => $pizza->id,
            'quantity' => 1,
            'status' => 'pending',
        ]);

        $orderB = Order::create([
            'user_id' => $customerB->id,
            'pizza_id' => $pizza->id,
            'quantity' => 3,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($customerA)->getJson('/dashboard/orders.json');
        $response->assertOk();
        $ids = collect($response->json())->pluck('id')->all();

        $this->assertContains($orderA->id, $ids);
        $this->assertNotContains($orderB->id, $ids);
    }

    public function test_customer_is_forbidden_from_admin_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $pizza = Pizza::factory()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'pizza_id' => $pizza->id,
            'quantity' => 1,
            'status' => 'pending',
        ]);

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/admin/dashboard/orders.json')->assertForbidden();
        $this->actingAs($customer)->patch("/admin/orders/{$order->id}/approve")->assertForbidden();
    }

    public function test_admin_can_view_and_approve_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $pizza = Pizza::factory()->create(['name' => 'Margherita', 'price' => 1200]);

        $order = Order::create([
            'user_id' => $customer->id,
            'pizza_id' => $pizza->id,
            'quantity' => 2,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();

        $this->actingAs($admin)
            ->patchJson("/admin/orders/{$order->id}/approve")
            ->assertOk()
            ->assertJsonPath('order.status', 'approved');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'approved',
        ]);
    }
}
