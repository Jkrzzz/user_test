@extends('layouts.app')
@section('content')
    <form action="{{ route('user.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="inputUserId" class="form-label">User ID</label>
            <input type="text" class="form-control @error('user_id') is-invalid @enderror" id="inputUserId" name="user_id"
                placeholder="Enter user ID" maxlength="16" pattern="[A-Za-z0-9]+"
                title="Half-width alphanumeric characters only" value="{{ old('user_id') }}">
            <div class="form-text">Unique ID, max 16 characters, half-width alphanumeric only.</div>
            @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputUsername" class="form-label">Username</label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="inputUsername"
                name="username" placeholder="Enter username" maxlength="16" value="{{ old('username') }}">
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputPassword" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="inputPassword"
                name="password" maxlength="16" pattern="[A-Za-z0-9]+" title="Half-width alphanumeric characters only">
            <div class="form-text">Max 16 characters, half-width alphanumeric only.</div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="togglePassword" onclick="togglePasswordVisibility()">
            <label class="form-check-label" for="togglePassword">Show Password</label>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary me-2">Register User</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection

@section('script')
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("inputPassword");
            const toggleCheckbox = document.getElementById("togglePassword");
            passwordInput.type = toggleCheckbox.checked ? "text" : "password";
        }
    </script>
@endsection
