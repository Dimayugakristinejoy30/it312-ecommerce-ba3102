@extends('layouts.app')

@section('title', 'Manage orders')

@section('content')
<h1 class="text-2xl font-bold mb-6">Manage orders</h1>

@if ($orders->isEmpty())
    <p>No orders yet.</p>
@else
    <div class="overflow-x-auto">
        <table class="w-full bg-white rounded shadow text-sm">
            <thead class="text-left border-b">
                <tr>
                    <th class="p-3">Order</th>
                    <th class="p-3">Customer</th>
                    <th class="p-3">Date</th>
                    <th class="p-3">Items</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Update status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-b">
                        <td class="p-3 font-medium">{{ $order->number() }}</td>
                        <td class="p-3">{{ $order->user->name }}</td>
                        <td class="p-3">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="p-3">{{ $order->items->sum('quantity') }}</td>
                        <td class="p-3">₱{{ number_format($order->total, 2) }}</td>
                        <td class="p-3 capitalize">{{ $order->status }}</td>
                        <td class="p-3">
                            @php($transitions = \App\Modules\Orders\Models\Order::TRANSITIONS[$order->status] ?? [])
                            @if ($transitions)
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" required class="border rounded px-2 py-1">
                                        @foreach ($transitions as $status)
                                            <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="rounded bg-gray-900 px-3 py-1 text-white">Save</button>
                                </form>
                            @else
                                <span class="text-gray-500">No further transitions</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endif
@endsection
