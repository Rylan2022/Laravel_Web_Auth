<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <form method="POST" action="{{ route('register.post') }}" class="bg-white p-6 rounded shadow-md w-96">
        @csrf
        <h2 class="text-2xl mb-4">Register</h2>

        <input type="text" name="name" placeholder="Name" class="w-full border p-2 mb-3" required>
        <input type="email" name="email" placeholder="Email" class="w-full border p-2 mb-3" required>
        <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-3" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" class="w-full border p-2 mb-3" required>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Register</button>

        <p class="mt-3 text-sm">Already have an account? <a href="/login" class="text-blue-600">Login</a></p>
    </form>
</body>
</html>
