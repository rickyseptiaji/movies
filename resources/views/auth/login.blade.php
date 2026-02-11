@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">
                <h4 class="text-center mb-4">🔐 Login</h4>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="/login">
                    @csrf
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username"
                         class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password"
                         class="form-control" required>
                    </div>

                    <button class="btn btn-dark btn-block">
                        Login
                    </button>
                </form>

                <small class="text-muted d-block text-center mt-3">
                    Username: aldmic <br>
                    Password: 123abc123
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
