@extends('layouts.app')

@section('title', 'Add Address')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('addresses.index') }}" class="text-sm font-medium text-gray-700 hover:underline">&larr; Back to Address Book</a>
    <section class="mt-4 rounded-lg border bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-2xl font-bold">Add Address</h1>
        <form method="POST" action="{{ route('addresses.store') }}" class="space-y-4">
            @include('users::account.addresses._form')
            <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Save Address</button>
        </form>
    </section>
</div>
@endsection
