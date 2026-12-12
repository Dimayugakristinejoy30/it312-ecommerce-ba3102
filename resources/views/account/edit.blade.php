@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Account Settings</h1>
    <p><a href="{{ route('addresses.index') }}">Manage Address Book</a></p>

    <section>
        <h2>Profile Information</h2>
        @if (session('status'))
            <div role="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('account.update') }}">
            @csrf
            @method('PUT')

            <div>
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <span>{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <span>{{ $message }}</span> @enderror
            </div>

            <button type="submit">Save Profile</button>
        </form>
    </section>

    <hr>

    <section>
        <h2>Change Password</h2>
        @if (session('password_status'))
            <div role="alert">{{ session('password_status') }}</div>
        @endif

        <form method="POST" action="{{ route('account.password') }}">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password">Current Password</label>
                <input id="current_password" type="password" name="current_password" required>
                @error('current_password') <span>{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password">New Password (min 8 characters)</label>
                <input id="password" type="password" name="password" required>
                @error('password') <span>{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password_confirmation">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <button type="submit">Update Password</button>
        </form>
    </section>
</div>
@endsection
