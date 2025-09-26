@extends('layouts.app')
@section('content')
    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="inputUserId" class="form-label">User ID</label>
            <input type="text" class="form-control" id="inputUserId" name="user_id"
                value="{{ old('user_id', $user->user_id) }}" readonly>
            <div class="form-text">User ID cannot be changed.</div>
        </div>

        <div class="mb-3">
            <label for="inputUsername" class="form-label">Username</label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="inputUsername"
                name="username" maxlength="16" value="{{ old('username', $user->username) }}">
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputPassword" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="inputPassword"
                name="password" maxlength="16" pattern="[A-Za-z0-9]+" title="Half-width alphanumeric characters only">
            <div class="form-text">Leave blank if you don't want to change the password.</div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="togglePassword" onclick="togglePasswordVisibility()">
            <label class="form-check-label" for="togglePassword">Show Password</label>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary me-2">Update User</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>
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
