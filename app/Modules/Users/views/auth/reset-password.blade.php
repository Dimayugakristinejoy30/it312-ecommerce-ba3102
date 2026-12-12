@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="mx-auto max-w-lg rounded-lg border bg-white p-6 shadow-sm">
    <h1 class="text-2xl font-bold">Reset Password</h1>
    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="space-y-1">
            <label for="email" class="block text-sm font-medium">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
            @error('email') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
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

        <button type="submit" class="w-full rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Reset Password</button>
    </form>
</div>
@endsection
