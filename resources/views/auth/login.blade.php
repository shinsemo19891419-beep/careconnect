<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CareConnect AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body
    class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">CareConnect AI</h1>
            <p class="text-slate-400">Welcome back! Please login to your account</p>
        </div>

        <!-- Login Card -->
        <div class="bg-slate-800/50 backdrop-blur-lg rounded-2xl shadow-2xl border border-slate-700/50 p-8">
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-500/10 border border-green-500/50 rounded-lg text-green-400 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-500/10 border border-red-500/50 rounded-lg">
                    <div class="text-red-400 text-sm font-semibold mb-2">Whoops! Something went wrong.</div>
                    <ul class="list-disc list-inside text-red-400 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username"
                        class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition"
                        placeholder="Enter your email">
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition"
                        placeholder="Enter your password">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 text-primary-500 bg-slate-900 border-slate-700 rounded focus:ring-primary-500 focus:ring-2">
                        <span class="ml-2 text-sm text-slate-400">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-primary-400 hover:text-primary-300 transition">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3 px-4 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white font-semibold rounded-lg shadow-lg shadow-primary-600/20 transition duration-200 transform hover:scale-[1.02]">
                    Sign In
                </button>
            </form>

            <!-- Register Link -->
            <div class="mt-6 text-center">
                <p class="text-slate-400 text-sm">
                    Don't have an account?
                    <a href="{{ route('register') }}"
                        class="text-primary-400 hover:text-primary-300 font-semibold transition">
                        Register here
                    </a>
                </p>
            </div>
        </div>

        <!-- Test Accounts Info -->
        <div class="mt-6 p-4 bg-slate-800/30 backdrop-blur-sm rounded-lg border border-slate-700/30">
            <p class="text-slate-400 text-xs text-center mb-2">Test Accounts (password: password123)</p>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <div class="text-slate-500">
                    <span class="text-primary-400">Nurse:</span> sarah.nurse@test.com
                </div>
                <div class="text-slate-500">
                    <span class="text-primary-400">Patient:</span> robert.patient@test.com
                </div>
            </div>
        </div>
    </div>
</body>

</html>