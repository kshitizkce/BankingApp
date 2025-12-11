@extends('layouts.app')

@section('title', 'Transaction History - Smart Bank')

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
        <h1>Transaction History</h1>
        <p class="muted-text">Full list of credits and debits for your account.</p>
    </div>

    <div class="card-body">
        <table class="table-small">
            <thead>
                <tr>
                    <th>Date &amp; Time</th>
                    <th>Type</th>
                    <th>Amount (Rs.)</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $t)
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
                @empty
                    <tr>
                        <td colspan="4" class="muted-text">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-sm">
            {{ $transactions->links() }}
        </div>

        <div class="inline-actions">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
