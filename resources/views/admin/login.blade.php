<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <form method="POST" action="{{ route('admin.login.submit') }}" class="panel login-box w-100 p-4">
        @csrf
        <h1 class="h4 mb-4">Admin sign in</h1>

        @error('email')
            <div class="alert alert-danger py-2">{{ $message }}</div>
        @enderror

        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required autofocus>

        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control mb-3" required>

        <div class="form-check mb-3">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label class="form-check-label" for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Sign in</button>
    </form>
</body>
</html>
