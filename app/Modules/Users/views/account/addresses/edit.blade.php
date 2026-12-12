@extends('layouts.app')

@section('title', 'Edit Address')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('addresses.index') }}" class="text-sm font-medium text-gray-700 hover:underline">&larr; Back to Address Book</a>
    <section class="mt-4 rounded-lg border bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-2xl font-bold">Edit Address</h1>
        <form method="POST" action="{{ route('addresses.update', $address) }}" class="space-y-4">
            @method('PUT')
            @include('users::account.addresses._form')
            <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Update Address</button>
        </form>
    </section>
</div>
@endsection
