@extends('layouts.app')

@section('title', 'Address Book')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Address Book</h1>
            <p class="mt-1 text-sm text-gray-600">Manage the addresses used for your orders.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('account.edit') }}" class="text-sm font-medium text-gray-700 hover:underline">Account Settings</a>
            <a href="{{ route('addresses.create') }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Add Address</a>
        </div>
    </div>

    @if (session('status'))
        <div role="alert" class="mb-4 rounded bg-green-100 px-4 py-3 text-green-800">{{ session('status') }}</div>
    @endif

    @error('address')
        <div role="alert" class="mb-4 rounded bg-red-100 px-4 py-3 text-red-800">{{ $message }}</div>
    @enderror

    @forelse ($addresses as $address)
        <article class="mb-4 rounded-lg border bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-semibold">{{ $address->recipient }}</h2>
                        @if ($address->is_default)
                            <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-800">Default</span>
                        @endif
                    </div>
                    <address class="mt-2 text-sm not-italic leading-6 text-gray-700">
                        {{ $address->street }}<br>
                        @if ($address->barangay){{ $address->barangay }}, @endif{{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}<br>
                        @if ($address->region){{ $address->region }}<br>@endif
                        Phone: {{ $address->phone }}
                    </address>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-sm">
                    <a href="{{ route('addresses.edit', $address) }}" class="font-medium text-gray-700 hover:underline">Edit</a>
                    @unless ($address->is_default)
                        <form method="POST" action="{{ route('addresses.default', $address) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="font-medium text-gray-700 hover:underline">Set as Default</button>
                        </form>

                        <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('Delete this address?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-medium text-red-700 hover:underline">Delete</button>
                        </form>
                    @endunless
                </div>
            </div>
        </article>
    @empty
        <div class="rounded-lg border border-dashed bg-white px-6 py-12 text-center">
            <h2 class="font-semibold">No saved addresses</h2>
            <p class="mt-1 text-sm text-gray-600">Add an address to make checkout quicker.</p>
            <a href="{{ route('addresses.create') }}" class="mt-4 inline-block rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Add Address</a>
        </div>
    @endforelse
</div>
@endsection
