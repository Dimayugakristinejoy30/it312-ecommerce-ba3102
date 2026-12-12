@extends('layouts.app')

@section('title', 'Order '.$order->number())

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-2xl font-bold">Order {{ $order->number() }}</h1>
    <a class="underline" href="{{ route('orders.index') }}">Back to my orders</a>
</div>

<div class="grid md:grid-cols-3 gap-6">
    <section class="md:col-span-2 bg-white rounded shadow p-5">
        <h2 class="font-semibold mb-3">Items</h2>
        <ul class="divide-y">
            @foreach ($order->items as $item)
                <li class="py-3 flex justify-between gap-4">
                    <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                    <span>₱{{ number_format($item->unit_price * $item->quantity, 2) }}</span>
                </li>
            @endforeach
        </ul>
    </section>

    <aside class="space-y-6">
        <section class="bg-white rounded shadow p-5">
            <h2 class="font-semibold mb-3">Order summary</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt>Status</dt><dd class="capitalize">{{ $order->status }}</dd></div>
                <div class="flex justify-between"><dt>Subtotal</dt><dd>₱{{ number_format($order->subtotal, 2) }}</dd></div>
                <div class="flex justify-between"><dt>Discount</dt><dd>−₱{{ number_format($order->discount, 2) }}</dd></div>
                <div class="flex justify-between"><dt>Shipping</dt><dd>₱{{ number_format($order->shipping_fee, 2) }}</dd></div>
                <div class="flex justify-between font-bold border-t pt-2"><dt>Total</dt><dd>₱{{ number_format($order->total, 2) }}</dd></div>
                <div class="flex justify-between"><dt>Payment method</dt><dd class="uppercase">{{ $order->payment_method }}</dd></div>
                <div class="flex justify-between"><dt>Payment status</dt><dd class="capitalize">{{ $order->payments->sortByDesc('id')->first()?->status ?? 'not recorded' }}</dd></div>
            </dl>
        </section>

        <section class="bg-white rounded shadow p-5">
            <h2 class="font-semibold mb-2">Shipping address</h2>
            <p class="text-sm">{{ $order->shipping_address ?: ($order->address?->fullAddress() ?? 'No address recorded.') }}</p>
        </section>

        <section class="bg-white rounded shadow p-5">
            <h2 class="font-semibold mb-2">Tracking</h2>
            @if ($tracking)
                <p class="text-sm">Courier: {{ $tracking->courier ?: 'Not assigned' }}</p>
                <p class="text-sm">Tracking number: {{ $tracking->tracking_number ?: 'Not available' }}</p>
                <p class="text-sm">Shipment status: {{ $tracking->status }}</p>
            @else
                <p class="text-sm text-gray-600">Tracking is not available yet.</p>
            @endif
        </section>

        @if ($order->status === \App\Modules\Orders\Models\Order::PENDING)
            <form method="POST" action="{{ route('orders.cancel', $order) }}">
                @csrf
                <button class="rounded bg-red-700 px-4 py-2 text-white">Cancel order</button>
            </form>
        @endif
    </aside>
</div>
@endsection
