<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>


    <script src="https://cdn.tailwindcss.com"></script>


    <style>
        :root {
            --base-color: #16a34a;
            --base-color-light: #22c55e;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex justify-center items-center min-h-screen">

        <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md border"
            style="border-color: var(--base-color-light);">

            <h2 class="text-2xl font-bold text-center mb-6" style="color: var(--base-color);">
                Login ke Dashboard
            </h2>

            @if (session('error'))
                <p class="text-red-600 text-sm mb-3">{{ session('error') }}</p>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <label class="font-semibold text-gray-700">Email</label>
                <input type="email" name="email" required
                    class="w-full px-4 py-2 border rounded-lg mb-4 focus:ring-2"
                    style="border-color: var(--base-color-light);">

                <label class="font-semibold text-gray-700">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border rounded-lg mb-6 focus:ring-2"
                    style="border-color: var(--base-color-light);">

                <button class="w-full py-2 rounded-lg text-white font-semibold"
                    style="background-color: var(--base-color);">
                    Login
                </button>
            </form>

            {{-- <p class="text-center text-gray-600 text-sm mt-4">
                Belum punya akun?
                <a href="{{ route('register') }}" style="color: var(--base-color);" class="font-semibold">Register</a>
            </p> --}}

        </div>
    </div>

</body>

</html>
