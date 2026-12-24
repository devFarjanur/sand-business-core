@extends('layout')

@section('content')
    <div class="d-flex justify-content-center align-items-center min-vh-100">

        <form method="post" action="{{ route('login') }}" class="card card-body shadow-sm border-0 w-100"
            style="max-width:360px">

            @csrf

            <h1 class="h4 text-center mb-4">Admin Login</h1>

            <label class="form-label" for="login">Username</label>

            <input class="form-control mb-3" id="login" name="login" value="{{ old('login') }}"
                placeholder="Enter username" required autofocus>

            <label class="form-label" for="password">Password</label>

            <input class="form-control mb-4" type="password" id="password" name="password"
                placeholder="Enter your password" required>

            <button type="submit" class="btn btn-dark w-100">
                Login
            </button>

        </form>

    </div>
@endsection
