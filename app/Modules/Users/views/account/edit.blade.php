@extends('layouts.app')

@section('title', 'Account Settings')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Account Settings</h1>
            <p class="mt-1 text-sm text-gray-600">Manage your profile and password.</p>
        </div>
        <a href="{{ route('addresses.index') }}" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
            Manage Addresses
        </a>
    </div>

    <section class="mb-8 rounded-lg border bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-xl font-semibold">Profile Information</h2>
        @if (session('status'))
            <div role="alert" class="mb-4 rounded bg-green-100 px-4 py-3 text-green-800">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('account.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1">
                <label for="name" class="block text-sm font-medium">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                @error('name') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                @error('email') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Save Profile</button>
        </form>
    </section>

    <section class="rounded-lg border bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-xl font-semibold">Change Password</h2>
        @if (session('password_status'))
            <div role="alert" class="mb-4 rounded bg-green-100 px-4 py-3 text-green-800">{{ session('password_status') }}</div>
        @endif

        <form method="POST" action="{{ route('account.password') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-1">
                <label for="current_password" class="block text-sm font-medium">Current Password</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                @error('current_password') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label for="password" class="block text-sm font-medium">New Password (min 8 characters)</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                @error('password') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label for="password_confirmation" class="block text-sm font-medium">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
            </div>

            <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Update Password</button>
        </form>
    </section>
</div>
@endsection
