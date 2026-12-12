<?php

namespace Tests\Feature\Orders;

use App\Contracts\OrderServiceInterface;
use App\Events\OrderCancelled;
use App\Models\User;
use App\Modules\Cart\Models\CartItem;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use App\Modules\Orders\Models\OrderItem;
use App\Modules\Payments\Models\Payment;
use App\Modules\Shipping\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use InvalidArgumentException;
use Tests\TestCase;

class OrdersMustItemsTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_checkout_uses_server_totals_and_deducts_stock_once(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::firstOrFail();
        $stockBefore = $product->stock;
        CartItem::create(['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'payment_method' => 'cod',
                'voucher_code' => 'WELCOME10',
                'subtotal' => 0,
                'total' => 0,
                'items' => [],
            ])
            ->assertRedirect(route('orders.index'));

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame(440.0, (float) $order->subtotal);
        $this->assertSame(44.0, (float) $order->discount);
        $this->assertSame(546.0, (float) $order->total);
        $this->assertSame($stockBefore - 2, $product->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 1);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_checkout_rejects_an_empty_cart(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();

        $this->actingAs($customer)
            ->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Your cart is empty.');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_rejects_unavailable_stock_without_clearing_cart_or_creating_order(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::firstOrFail();
        $unavailableProduct = Product::where('id', '!=', $product->id)->firstOrFail();
        $unavailableProduct->update(['stock' => 1]);
        CartItem::create(['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 1]);
        CartItem::create(['user_id' => $customer->id, 'product_id' => $unavailableProduct->id, 'quantity' => 2]);

        $this->actingAs($customer)
            ->from(route('checkout.show'))
            ->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('checkout.show'))
            ->assertSessionHas('error', $unavailableProduct->name.' is unavailable or has insufficient stock.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('cart_items', 2);
    }

    public function test_checkout_rejects_inactive_product_without_clearing_cart_or_creating_order(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::firstOrFail();
        $product->update(['is_active' => false]);
        CartItem::create(['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($customer)
            ->from(route('checkout.show'))
            ->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('checkout.show'))
            ->assertSessionHas('error', $product->name.' is unavailable or has insufficient stock.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_customer_can_cancel_pending_order_once_and_invalid_transition_is_rejected(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $order = $this->makeOrder($customer);
        Event::fake([OrderCancelled::class]);

        $this->actingAs($customer)
            ->post(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('success');

        $this->assertSame(Order::CANCELLED, $order->fresh()->status);
        Event::assertDispatchedTimes(OrderCancelled::class, 1);

        $this->actingAs($customer)
            ->from(route('orders.show', $order))
            ->post(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('error', 'Only pending orders can be cancelled.');
        Event::assertDispatchedTimes(OrderCancelled::class, 1);

        $this->expectException(InvalidArgumentException::class);
        app(OrderServiceInterface::class)->updateStatus($order->id, Order::CANCELLED);
    }

    public function test_customer_cannot_cancel_another_customers_order_or_a_non_pending_order(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $other = User::create([
            'name' => 'Another Customer',
            'email' => 'other@shop.test',
            'password' => 'password',
            'role' => 'customer',
        ]);
        $order = $this->makeOrder($customer);

        $this->actingAs($other)->post(route('orders.cancel', $order))->assertForbidden();

        $order->update(['status' => Order::PAID]);
        $this->actingAs($customer)
            ->from(route('orders.show', $order))
            ->post(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('error', 'Only pending orders can be cancelled.');
    }

    public function test_order_detail_is_owner_only_and_shows_items_totals_payment_and_tracking_fallback(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $other = User::create([
            'name' => 'Another Customer',
            'email' => 'other@shop.test',
            'password' => 'password',
            'role' => 'customer',
        ]);
        $order = $this->makeOrder($customer, [
            'shipping_address' => '123 Test Street, Batangas',
            'subtotal' => 100,
            'discount' => 5,
            'shipping_fee' => 10,
            'total' => 105,
        ]);
        $product = Product::firstOrFail();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Saved product name',
            'quantity' => 1,
            'unit_price' => 100,
        ]);
        Payment::create([
            'order_id' => $order->id,
            'method' => 'cod',
            'status' => Payment::PENDING,
            'amount' => 105,
        ]);

        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($customer)->get(route('orders.index'))
            ->assertOk()
            ->assertSee(route('orders.show', $order), false);
        $this->actingAs($customer)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->number())
            ->assertSee('Saved product name')
            ->assertSee('123 Test Street, Batangas')
            ->assertSee('₱105.00')
            ->assertSee('pending')
            ->assertSee('Tracking is not available yet.');

        Shipment::create([
            'order_id' => $order->id,
            'courier' => 'Test Courier',
            'tracking_number' => 'TRACK-123',
            'status' => 'shipped',
        ]);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Test Courier')
            ->assertSee('TRACK-123')
            ->assertSee('shipped');
    }

    public function test_admin_orders_are_protected_and_status_updates_use_valid_transitions(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $order = $this->makeOrder($customer);

        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->number());

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => Order::PAID])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame(Order::PAID, $order->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => Order::COMPLETED])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame(Order::PAID, $order->fresh()->status);
    }

    private function makeOrder(User $customer, array $attributes = []): Order
    {
        return Order::create(array_merge([
            'user_id' => $customer->id,
            'status' => Order::PENDING,
            'subtotal' => 100,
            'discount' => 0,
            'shipping_fee' => 0,
            'total' => 100,
            'payment_method' => 'cod',
        ], $attributes));
    }
}
