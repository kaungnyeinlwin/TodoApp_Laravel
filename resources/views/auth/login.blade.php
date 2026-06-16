<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TodoApp</title>
    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <!-- Header -->
            <div class="px-8 pt-8 pb-6 border-b border-slate-100">
                <h1 class="text-2xl font-bold text-slate-900">Welcome Back</h1>
                <p class="text-slate-600 text-sm mt-2">Sign in to access your todos</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="px-8 py-6 space-y-5">
                @csrf

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <p class="text-red-800 text-sm font-medium">{{ $errors->first() }}</p>
                    </div>
                @endif

                <!-- Email Field -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-semibold text-slate-700">
                        Email Address
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white text-slate-900 placeholder-slate-400"
                        placeholder="you@example.com"
                    >
                </div>

                <!-- Password Field -->
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-semibold text-slate-700">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white text-slate-900 placeholder-slate-400"
                        placeholder="Enter your password"
                    >
                </div>

                <!-- Remember & Forgot Password -->
                <div class="flex items-center justify-between pt-2">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input
                            name="remember"
                            type="checkbox"
                            class="w-4 h-4 border border-slate-300 rounded text-blue-600 focus:ring-2 focus:ring-blue-500 cursor-pointer"
                        >
                        <span class="text-sm text-slate-600 font-medium">Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium transition">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Sign In Button -->
                <button
                    type="submit"
                    class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition transform hover:scale-105 active:scale-95 shadow-md mt-6"
                >
                    Sign In
                </button>
            </form>

            <!-- Footer -->
            <div class="px-8 py-6 bg-slate-50 rounded-b-2xl border-t border-slate-100 text-center">
                <p class="text-slate-600 text-sm">
                    Don't have an account?
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition">
                            Create one
                        </a>
                    @endif
                </p>
            </div>
        </div>

        <!-- Footer Text -->
        <p class="text-center text-slate-500 text-xs mt-6">
            By signing in, you agree to our Terms of Service
        </p>
    </div>
</body>
</html>