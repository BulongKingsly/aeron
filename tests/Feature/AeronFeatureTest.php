<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AeronFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_can_view_storefront_lists_and_detail_pages_without_edit_controls(): void
    {
        $product = Product::firstOrFail();
        $order = Order::firstOrFail();
        $supplier = Supplier::firstOrFail();
        $category = Category::firstOrFail();

        $this->get(route('home'))->assertOk()->assertSee('AERON')->assertSee('October 2026');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertDontSee('+ Add Flavor / Product');

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name)
            ->assertDontSee('Edit Product')
            ->assertDontSee('Adjust Stock');

        $this->get(route('categories.index'))->assertOk()->assertDontSee('+ Add Pod Line');
        $this->get(route('categories.show', $category))->assertOk()->assertSee($category->name);
        $this->get(route('suppliers.index'))->assertOk()->assertDontSee('+ Add Supplier');
        $this->get(route('suppliers.show', $supplier))->assertOk()->assertSee($supplier->name);
        $this->get(route('orders.index'))->assertOk()->assertDontSee('+ New Order');
        $this->get(route('orders.show', $order))->assertOk()->assertDontSee('Attach to Order');
    }

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $this->get(route('products.create'))->assertRedirect(route('login'));
        $this->get(route('orders.create'))->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('categories.create'))->assertRedirect(route('login'));
    }

    public function test_registration_hashes_password_ignores_is_admin_and_logs_user_in(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'New Staff',
            'email' => 'NewStaff@Aeron.Test',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'is_admin' => true,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'newstaff@aeron.test')->firstOrFail();
        $this->assertFalse($user->is_admin);
        $this->assertNotSame('secret1234', $user->password);
        $this->assertTrue(Hash::check('secret1234', $user->password));

        $this->get(route('dashboard'))->assertOk()->assertSee('New Staff');
    }

    public function test_login_with_wrong_password_keeps_email_and_shows_error(): void
    {
        $response = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'staff@aeron.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertSame('staff@aeron.test', session()->getOldInput('email'));
    }

    public function test_owner_can_edit_their_own_product_with_same_sku_and_other_user_gets_403(): void
    {
        $staff = User::where('email', 'staff@aeron.test')->firstOrFail();
        $jamie = User::where('email', 'jamie@aeron.test')->firstOrFail();
        $staffProduct = Product::where('user_id', $staff->id)->firstOrFail();

        // Owner can edit and save keeping the same SKU (Rule::unique()->ignore)
        $this->actingAs($staff)
            ->put(route('products.update', $staffProduct), [
                'category_id' => $staffProduct->category_id,
                'supplier_id' => $staffProduct->supplier_id,
                'sku' => $staffProduct->sku,
                'name' => 'Updated Product Title',
                'brand' => $staffProduct->brand,
                'description' => 'Updated description',
                'price' => 1500.00,
                'stock' => $staffProduct->stock,
            ])
            ->assertRedirect(route('products.show', $staffProduct))
            ->assertSessionHas('success');

        $this->assertSame('Updated Product Title', $staffProduct->fresh()->name);

        // Non-owner non-admin gets 403 Forbidden
        $this->actingAs($jamie)
            ->get(route('products.edit', $staffProduct))
            ->assertForbidden();

        $this->actingAs($jamie)
            ->delete(route('products.destroy', $staffProduct))
            ->assertForbidden();
    }

    public function test_non_admin_blocked_from_admin_routes_and_admin_can_edit_any_record(): void
    {
        $staff = User::where('email', 'staff@aeron.test')->firstOrFail();
        $admin = User::where('email', 'admin@aeron.test')->firstOrFail();
        $staffProduct = Product::where('user_id', $staff->id)->firstOrFail();

        $this->actingAs($staff)->get(route('categories.create'))->assertForbidden();
        $this->actingAs($staff)->get(route('suppliers.create'))->assertForbidden();

        $this->actingAs($admin)->get(route('categories.create'))->assertOk();
        $this->actingAs($admin)->get(route('products.edit', $staffProduct))->assertOk();
    }

    public function test_custom_sku_validation_rule_rejects_invalid_format(): void
    {
        $staff = User::where('email', 'staff@aeron.test')->firstOrFail();
        $category = Category::firstOrFail();
        $supplier = Supplier::firstOrFail();

        $this->actingAs($staff)
            ->post(route('products.store'), [
                'category_id' => $category->id,
                'supplier_id' => $supplier->id,
                'sku' => 'invalid sku!',
                'name' => 'Bad SKU Item',
                'price' => 500,
                'stock' => 5,
            ])
            ->assertSessionHasErrors('sku');

        $this->assertDatabaseMissing('products', ['name' => 'Bad SKU Item']);
    }

    public function test_order_pivot_attach_update_detach_and_sync_operations(): void
    {
        $staff = User::where('email', 'staff@aeron.test')->firstOrFail();
        $order = Order::where('user_id', $staff->id)->firstOrFail();
        $attachedIds = $order->products()->pluck('products.id')->all();
        $newProduct = Product::whereNotIn('id', $attachedIds)->firstOrFail();

        // Attach
        $this->actingAs($staff)
            ->post(route('orders.items.attach', $order), [
                'product_id' => $newProduct->id,
                'quantity' => 3,
                'unit_price' => 450.00,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('order_product', [
            'order_id' => $order->id,
            'product_id' => $newProduct->id,
            'quantity' => 3,
        ]);

        // Update existing pivot
        $this->actingAs($staff)
            ->patch(route('orders.items.update', [$order, $newProduct]), [
                'quantity' => 5,
                'unit_price' => 425.50,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('order_product', [
            'order_id' => $order->id,
            'product_id' => $newProduct->id,
            'quantity' => 5,
        ]);

        // Detach
        $this->actingAs($staff)
            ->delete(route('orders.items.detach', [$order, $newProduct]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('order_product', [
            'order_id' => $order->id,
            'product_id' => $newProduct->id,
        ]);

        // Sync
        $twoProducts = Product::take(2)->get();
        $this->actingAs($staff)
            ->put(route('orders.items.sync', $order), [
                'selected' => $twoProducts->pluck('id')->all(),
                'quantities' => [
                    $twoProducts[0]->id => 2,
                    $twoProducts[1]->id => 4,
                ],
                'unit_prices' => [
                    $twoProducts[0]->id => 300.00,
                    $twoProducts[1]->id => 600.00,
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(2, $order->products()->count());
    }

    public function test_has_many_through_supplier_page_displays_stock_movements(): void
    {
        $supplier = Supplier::whereHas('stockLogs')->firstOrFail();

        $this->get(route('suppliers.show', $supplier))
            ->assertOk()
            ->assertSee($supplier->name)
            ->assertSee('Stock Movements Across All Supplied Products')
            ->assertSee($supplier->stockLogs()->firstOrFail()->reason);
    }

    public function test_restrict_on_delete_blocks_deleting_category_with_products(): void
    {
        $admin = User::where('email', 'admin@aeron.test')->firstOrFail();
        $category = Category::has('products')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_stock_adjustment_prevents_negative_stock(): void
    {
        $admin = User::where('email', 'admin@aeron.test')->firstOrFail();
        $product = Product::where('stock', '>', 0)->firstOrFail();
        $originalStock = $product->stock;

        $this->actingAs($admin)
            ->post(route('products.adjust', $product), [
                'delta' => -($originalStock + 5),
                'reason' => 'Over-deduction test',
            ])
            ->assertSessionHasErrors('delta');

        $this->assertSame($originalStock, $product->fresh()->stock);
    }

    public function test_products_index_query_count_stays_constant_as_rows_grow(): void
    {
        DB::enableQueryLog();
        $this->get(route('products.index'))->assertOk();
        $initialQueries = count(DB::getQueryLog());

        // Add 15 more products to verify no N+1 query growth
        $admin = User::where('email', 'admin@aeron.test')->firstOrFail();
        $cat = Category::firstOrFail();
        $sup = Supplier::firstOrFail();

        for ($i = 1; $i <= 15; $i++) {
            $admin->products()->create([
                'category_id' => $cat->id,
                'supplier_id' => $sup->id,
                'sku' => sprintf('TST-NPL-%03d', $i),
                'name' => "Load Test Product {$i}",
                'brand' => 'Aeron',
                'price' => 500 + $i,
                'stock' => 10,
            ]);
        }

        DB::flushQueryLog();
        $this->get(route('products.index'))->assertOk();
        $afterQueries = count(DB::getQueryLog());

        $this->assertSame($initialQueries, $afterQueries);
    }

    public function test_owner_admin_credentials_can_log_in_and_access_stock_manager(): void
    {
        $this->post(route('login.submit'), [
            'email' => 'bulongkingsly@gmail.com',
            'password' => 'admin123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->get(route('dashboard'))->assertOk()->assertSee('Stock Manager Dashboard');
        $this->get(route('categories.create'))->assertOk();
    }
}
