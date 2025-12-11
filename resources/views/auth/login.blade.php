@extends('layouts.app')

@section('title', 'Login - Smart Bank')

@section('content')
<div class="card-page-center">
    <div class="card">
        <div class="card-header">
            <h1>Smart Digital Banking System</h1>
            <p>Log in using your email or phone number.</p>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="error-list">
                    <strong>There was a problem:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="login">Email or Phone</label>
                    <input id="login" type="text" name="login" value="{{ old('login') }}">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password">
                </div>

                <button type="submit" class="btn btn-primary btn-full">Log In</button>

                <p class="muted-text mt-sm">
                    Demo users: <br>
                    ram@example.com / password <br>
                    sita@example.com / password
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
