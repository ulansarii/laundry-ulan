<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_order_statistics_and_recent_orders(): void
    {
        $user = User::factory()->create();

        Order::create([
            'invoice_code' => 'INV-TEST-001',
            'customer_name' => 'Alinda',
            'customer_phone' => '081234567890',
            'service_name' => 'Cuci Kering Lipat',
            'package_type' => 'Reguler',
            'quantity' => 3,
            'total_amount' => 21000,
            'status' => 'Diproses',
            'is_paid' => true,
        ]);

        Order::create([
            'invoice_code' => 'INV-TEST-002',
            'customer_name' => 'Budi',
            'customer_phone' => '081298765432',
            'service_name' => 'Cuci Setrika',
            'package_type' => 'Express',
            'quantity' => 4,
            'total_amount' => 48000,
            'status' => 'Siap Diambil',
            'is_paid' => false,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('INV-TEST-001');
        $response->assertSee('Alinda');
        $response->assertSee('21.000');
    }

    public function test_kasir_page_can_be_rendered_and_stores_transaction(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('kasir'))->assertOk();

        $response = $this->actingAs($user)->post(route('kasir.store'), [
            'customer_name' => 'Rina',
            'phone' => '081234567890',
            'service' => 'Cuci Setrika',
            'package' => 'Express',
            'weight' => 4,
            'payment_status' => 'Lunas',
            'notes' => 'Pisahkan baju putih',
        ]);

        $response->assertRedirect(route('kasir'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Rina',
            'customer_phone' => '081234567890',
            'service_name' => 'Cuci Setrika',
            'package_type' => 'Express',
            'total_amount' => 48000,
            'is_paid' => 1,
            'status' => 'Menunggu',
            'notes' => 'Pisahkan baju putih',
        ]);
    }

    public function test_kasir_requires_minimum_three_kg_weight(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('kasir'))->post(route('kasir.store'), [
            'customer_name' => 'Rina',
            'phone' => '081234567890',
            'service' => 'Cuci Kering Lipat',
            'package' => 'Reguler',
            'weight' => 2,
            'payment_status' => 'Belum Lunas',
        ]);

        $response->assertRedirect(route('kasir'));
        $response->assertSessionHasErrors('weight');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_orders_crud_and_filters_work(): void
    {
        $user = User::factory()->create();

        Order::create([
            'invoice_code' => 'INV-LEGACY-1',
            'customer_name' => 'Sari',
            'customer_phone' => '0811111111',
            'service_name' => 'Cuci Kering Lipat',
            'package_type' => 'Reguler',
            'quantity' => 3,
            'total_amount' => 21000,
            'status' => 'queued',
            'is_paid' => false,
        ]);

        $this->actingAs($user)
            ->get(route('orders.index', ['search' => 'Sari', 'status' => 'Menunggu']))
            ->assertOk()
            ->assertSee('INV-LEGACY-1')
            ->assertSee('Menunggu');

        $this->actingAs($user)->get(route('orders.create'))->assertOk();

        $this->actingAs($user)->post(route('orders.store'), [
            'customer_name' => 'Dina',
            'customer_phone' => '0822222222',
            'service_name' => 'Setrika Saja',
            'package_type' => 'Kilat',
            'quantity' => 5,
            'total_amount' => 50000,
            'payment_status' => 'Lunas',
            'status' => 'Diproses',
            'notes' => 'Cepat selesai',
        ])->assertRedirect(route('orders.index'));

        $order = Order::where('customer_name', 'Dina')->firstOrFail();

        $this->actingAs($user)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->invoice_code)
            ->assertSee('Cepat selesai');

        $this->actingAs($user)->get(route('orders.edit', $order))
            ->assertOk()
            ->assertSee('Dina');

        $this->actingAs($user)->put(route('orders.update', $order), [
            'customer_name' => 'Dina Updated',
            'customer_phone' => '0822222222',
            'service_name' => 'Setrika Saja',
            'package_type' => 'Kilat',
            'quantity' => 5,
            'total_amount' => 50000,
            'payment_status' => 'Lunas',
            'status' => 'Selesai',
            'notes' => 'Sudah diambil',
        ])->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'customer_name' => 'Dina Updated',
            'status' => 'Selesai',
            'notes' => 'Sudah diambil',
        ]);

        $this->actingAs($user)->delete(route('orders.destroy', $order))
            ->assertRedirect(route('orders.index'));

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_admin_seeder_runs_without_errors(): void
    {
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@gmail.com',
            'name' => 'Super Admin',
        ]);
    }

    public function test_seeded_admin_can_log_in_and_access_app_pages(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('orders.index'))->assertOk();
        $this->get(route('kasir'))->assertOk();
    }

    public function test_database_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@gmail.com',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
        $this->assertSame(2, User::count());
    }

    public function test_legacy_lowercase_packages_are_normalized_for_pricing_and_display(): void
    {
        $user = User::factory()->create();

        $this->assertSame(36000, Order::calculateTotal('Cuci Kering Lipat', 'kilat', 3));
        $this->assertSame(21000, Order::calculateTotal('Cuci Kering Lipat', 'regular', 3));

        $order = Order::create([
            'invoice_code' => 'INV-LEGACY-PKG',
            'customer_name' => 'Alinda',
            'customer_phone' => '081234567890',
            'service_name' => 'Cuci Kering Lipat',
            'package_type' => 'kilat',
            'quantity' => 3,
            'total_amount' => 27000,
            'status' => 'queued',
            'is_paid' => false,
        ]);

        $this->assertSame('Kilat', $order->displayPackage());

        $this->actingAs($user)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Kilat');

        $this->actingAs($user)
            ->get(route('orders.edit', $order))
            ->assertOk()
            ->assertSee('<option value="Kilat" selected>', false);
    }
}
