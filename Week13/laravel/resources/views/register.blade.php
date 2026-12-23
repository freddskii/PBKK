<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Registrasi</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
    <form method="post" action="{{ route('register') }}" novalidate>
        @csrf
        <h3>Form Registrasi</h3>

        @if (session('register_success'))
            <div class="success">{{ session('register_success') }}</div>
        @endif

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}">
        @error('email') <span class="error">{{ $message }}</span> @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        @error('password') <span class="error">{{ $message }}</span> @enderror

        <label for="password_confirmation">Password Confirmation</label>
        <input type="password" id="password_confirmation" name="password_confirmation">
        @error('password_confirmation') <span class="error">{{ $message }}</span> @enderror

        <input type="submit" value="Submit">
    </form>
</body>
</html>
