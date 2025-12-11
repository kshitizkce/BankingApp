@extends('layouts.app')

@section('title', 'Dashboard - Smart Bank')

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
        <h1>Welcome, {{ $user->name }}</h1>
        <p class="muted-text">Overview of your current account balance and recent activity.</p>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="flash-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="balance-box">
            <div>
                <div class="balance-label">Current Balance</div>
                <div class="balance-amount">Rs. {{ number_format($user->balance, 2) }}</div>
            </div>
            <div>
                <a href="{{ route('send.show') }}" class="btn btn-primary">Send Money</a>
            </div>
        </div>

        <h2>Recent Transactions</h2>
        <p class="muted-text mt-sm">Last 10 transactions on your account.</p>

        @if ($transactions->isEmpty())
            <p class="muted-text mt-sm">No transactions yet.</p>
        @else
            <table class="table-small mt-sm">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Type</th>
                        <th>Amount (Rs.)</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $t)
                        <tr>
                            <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if ($t->type === 'credit')
                                    <span class="chip chip-credit">Credit</span>
                                @else
                                    <span class="chip chip-debit">Debit</span>
                                @endif
                            </td>
                            <td>{{ number_format($t->amount, 2) }}</td>
                            <td>{{ $t->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
