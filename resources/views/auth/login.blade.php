<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <form method="POST" action="{{ route('postLogin') }}" class="bg-white p-6 rounded shadow-md w-96">
        @csrf
        <h2 class="text-2xl mb-4">Login</h2>

        <input type="email" name="email" placeholder="Email" class="w-full border p-2 mb-3" required>
        <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-3" required>

        @error('email')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Login</button>
        <p class="mt-3 text-sm">Don't have an account? <a href="{{ route('register') }}" class="text-blue-600">Register</a></p>
        <p class="mt-3 text-sm"><a href="{{ route('password.request') }}" class="text-blue-600">forgot password</a></p>
    </form>
</body>
</html>
