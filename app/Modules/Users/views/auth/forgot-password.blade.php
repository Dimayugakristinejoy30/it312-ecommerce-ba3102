@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="mx-auto max-w-lg rounded-lg border bg-white p-6 shadow-sm">
    <h1 class="text-2xl font-bold">Forgot Password</h1>
    <p class="mt-2 text-sm text-gray-600">Enter your email and, if an account exists, we'll send a password reset link.</p>

    @if (session('status'))
        <div role="status" class="mt-4 rounded bg-green-100 px-4 py-3 text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf
        <div class="space-y-1">
            <label for="email" class="block text-sm font-medium">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
            @error('email') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="w-full rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Send Password Reset Link</button>
    </form>
    <p class="mt-4 text-sm"><a href="{{ route('login') }}" class="underline">Back to login</a></p>
</div>
@endsection
