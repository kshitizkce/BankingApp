@extends('layouts.app')

@section('title', 'Profile - Smart Bank')

@section('content')
<div class="card-wide card">
    <div class="app-header">
        <div class="logo-title">
            <span>Smart</span> Digital Banking
        </div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('send.show') }}">Send Money</a>
            <a href="{{ route('history') }}">History</a>
            <a href="{{ route('profile') }}">Profile</a>
            <a href="{{ route('logout') }}" class="logout">Logout</a>
        </div>
    </div>

    <div class="card-header">
        <h1>Profile</h1>
        <p class="muted-text">Your personal details and account summary.</p>
    </div>

    <div class="card-body">
        <ul class="profile-list">
            <li><span class="label">Name:</span> {{ $user->name }}</li>
            <li><span class="label">Email:</span> {{ $user->email }}</li>
            <li><span class="label">Phone:</span> {{ $user->phone }}</li>
            <li><span class="label">Current Balance:</span> Rs. {{ number_format($user->balance, 2) }}</li>
            <li><span class="label">Customer Since:</span> {{ $user->created_at->format('Y-m-d') }}</li>
        </ul>

        <div class="inline-actions mt-md">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
