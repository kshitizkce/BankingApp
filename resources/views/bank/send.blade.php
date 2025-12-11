@extends('layouts.app')

@section('title', 'Send Money - Smart Bank')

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
        <h1>Send Money</h1>
        <p class="muted-text">Transfer funds to another user inside the system using email or phone.</p>
    </div>

    <div class="card-body">
        <div class="balance-box">
            <div>
                <div class="balance-label">Available Balance</div>
                <div class="balance-amount">Rs. {{ number_format($user->balance, 2) }}</div>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-list">
                <strong>Cannot process transfer:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('send.post') }}">
            @csrf

            <div class="form-group">
                <label for="receiver">Receiver (email or phone)</label>
                <input id="receiver" type="text" name="receiver" value="{{ old('receiver') }}">
            </div>

            <div class="form-group">
                <label for="amount">Amount (Rs.)</label>
                <input id="amount" type="number" step="0.01" name="amount" value="{{ old('amount') }}">
            </div>

            <button type="submit" class="btn btn-primary">Send Money</button>

            <div class="inline-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>
@endsection
