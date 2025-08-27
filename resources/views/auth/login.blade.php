<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaziland - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <!-- Judul -->
        <h1 class="text-3xl font-bold text-center mb-6 text-blue-600">Zaziland</h1>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    class="mt-1 block w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none border-gray-300">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mt-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required
                    class="mt-1 block w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none border-gray-300">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>

            <!-- Button -->
            <div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition">
                    Log In
                </button>
            </div>

        </form>
    </div>
    <script>
        document.querySelector("form").addEventListener("submit", function(e) {
            let valid = true;

            const email = document.getElementById("email");
            const password = document.getElementById("password");

            if (email.value.trim() === "") {
                document.getElementById("email-error").classList.remove("hidden");
                valid = false;
            } else {
                document.getElementById("email-error").classList.add("hidden");
            }

            if (password.value.trim() === "") {
                document.getElementById("password-error").classList.remove("hidden");
                valid = false;
            } else {
                document.getElementById("password-error").classList.add("hidden");
            }

            if (!valid) e.preventDefault();
        });
    </script>
</body>

</html>
