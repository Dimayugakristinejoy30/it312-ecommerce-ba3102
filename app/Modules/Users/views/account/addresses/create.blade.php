@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Address</h1>
    <form method="POST" action="{{ route('addresses.store') }}">
        @include('users::account.addresses._form')
        <button type="submit">Save Address</button>
    </form>
</div>
@endsection
