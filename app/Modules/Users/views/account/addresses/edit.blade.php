@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Address</h1>
    <form method="POST" action="{{ route('addresses.update', $address) }}">
        @method('PUT')
        @include('users::account.addresses._form')
        <button type="submit">Update Address</button>
    </form>
</div>
@endsection
