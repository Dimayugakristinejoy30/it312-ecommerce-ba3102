@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Address Book</h1>
    <a href="{{ route('addresses.create') }}">+ Add New Address</a>

    @if (session('status'))
        <div role="alert">{{ session('status') }}</div>
    @endif

    @error('address')
        <div role="alert">{{ $message }}</div>
    @enderror

    @forelse ($addresses as $address)
        <div style="border: 1px solid #ccc; padding: 1rem; margin-top: 1rem;">
            <strong>{{ $address->recipient }}</strong>
            @if ($address->is_default)
                <span>[Default]</span>
            @endif
            <p>
                {{ $address->street }}<br>
                {{ $address->barangay }} {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}<br>
                {{ $address->region }}<br>
                Phone: {{ $address->phone }}
            </p>

            <a href="{{ route('addresses.edit', $address) }}">Edit</a>

            @unless ($address->is_default)
                <form method="POST" action="{{ route('addresses.default', $address) }}" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Set as Default</button>
                </form>

                <form method="POST" action="{{ route('addresses.destroy', $address) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            @endunless
        </div>
    @empty
        <p>You have no saved addresses.</p>
    @endforelse
</div>
@endsection
