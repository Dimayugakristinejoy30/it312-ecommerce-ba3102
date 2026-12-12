<?php

namespace App\Modules\Orders\Services;

use App\Contracts\CartServiceInterface;
use App\Contracts\CatalogServiceInterface;
use App\Contracts\OrderServiceInterface;
use App\Contracts\ShippingServiceInterface;
use App\Contracts\UserServiceInterface;
use App\Contracts\VoucherServiceInterface;
use App\Events\OrderCancelled;
use App\Events\OrderPlaced;
use App\Modules\Orders\Exceptions\OrderCreationException;
use App\Modules\Orders\Models\Order;
use App\Modules\Users\Models\Address;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderService implements OrderServiceInterface
{
    public function __construct(
        private CartServiceInterface $cart,
        private CatalogServiceInterface $catalog,
        private UserServiceInterface $users,
        private VoucherServiceInterface $vouchers,
        private ShippingServiceInterface $shipping,
    ) {}

    public function createFromCart(int $userId, array $checkout = []): Order
    {
        // TODO (Orders team): use $checkout['address_id'] when the customer picks an address (after Users team builds the address book)
        $address = isset($checkout['address_id'])
            ? Address::where('user_id', $userId)->find($checkout['address_id'])
            : $this->users->getDefaultAddress($userId);

        $voucherCode = $checkout['voucher_code'] ?? null;
        $shippingFee = $this->shipping->getShippingFee($address);

        $order = DB::transaction(function () use ($userId, $address, $voucherCode, $shippingFee, $checkout) {
            $items = $this->cart->getItems($userId);

            if ($items->isEmpty()) {
                throw new OrderCreationException('The cart is empty.');
            }

            $products = [];
            $subtotal = 0.0;
            foreach ($items as $item) {
                if (! $this->catalog->isAvailable($item->product_id, $item->quantity)) {
                    $name = $item->product?->name ?? 'A product';
                    throw new OrderCreationException("{$name} is unavailable or has insufficient stock.");
                }

                $product = $this->catalog->getProduct($item->product_id);
                if (! $product) {
                    throw new OrderCreationException('A product in your cart is no longer available.');
                }

                $products[$item->id] = $product;
                $subtotal += $item->quantity * (float) $product->price;
            }

            $discount = $this->vouchers->apply($voucherCode, $subtotal);

            $order = Order::create([
                'user_id' => $userId,
                'status' => Order::PENDING,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal - $discount + $shippingFee,
                'voucher_code' => $discount > 0 ? $voucherCode : null,
                'payment_method' => $checkout['payment_method'] ?? 'cod',
                'address_id' => $address?->id,
                'shipping_address' => $address?->fullAddress(),
            ]);

            foreach ($items as $item) {
                $product = $products[$item->id];
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->price,
                ]);
            }

            $this->cart->clear($userId);

            return $order;
        });

        // Other modules react to this (stock, voucher, email, shipment)
        OrderPlaced::dispatch($order, $order->voucher_code);

        return $order;
    }

    public function find(int $orderId): ?Order
    {
        return Order::with('items')->find($orderId);
    }

    public function updateStatus(int $orderId, string $status): Order
    {
        if (! in_array($status, Order::STATUSES, true)) {
            throw new InvalidArgumentException("Unknown order status: {$status}");
        }

        $order = DB::transaction(function () use ($orderId, $status) {
            $order = Order::lockForUpdate()->findOrFail($orderId);
            if (! $order->canTransitionTo($status)) {
                throw new InvalidArgumentException("Order status cannot transition from {$order->status} to {$status}.");
            }

            $order->update(['status' => $status]);

            return $order;
        });

        if ($status === Order::CANCELLED) {
            OrderCancelled::dispatch($order);
        }

        return $order;
    }

    public function hasPurchased(int $userId, int $productId): bool
    {
        return Order::where('user_id', $userId)
            ->whereIn('status', [Order::PAID, Order::SHIPPED, Order::COMPLETED])
            ->whereHas('items', fn ($q) => $q->where('product_id', $productId))
            ->exists();
    }
}
