<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CareConnect AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                        },
                        secondary: {
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes gradient-shift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        body {
            background: linear-gradient(-45deg, #1e1b4b, #312e81, #4c1d95, #581c87, #0f172a);
            background-size: 400% 400%;
            animation: gradient-shift 15s ease infinite;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">CareConnect AI</h1>
            <p class="text-slate-300">Create your account to get started</p>
        </div>

        <!-- Registration Card -->
        <div class="bg-slate-900/60 backdrop-blur-lg rounded-2xl shadow-2xl border border-purple-500/30 p-8">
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

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-semibold text-slate-200 mb-2">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        autocomplete="name"
                        class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition"
                        placeholder="Enter your full name">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-slate-200 mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        autocomplete="username"
                        class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition"
                        placeholder="Enter your email">
                </div>

                <!-- Role Selection -->
                <div class="mb-4">
                    <label for="role" class="block text-sm font-semibold text-slate-200 mb-2">I am a</label>
                    <select id="role" name="role" required
                        class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition">
                        <option value="">Select your role</option>
                        <option value="patient" {{ old('role') == 'patient' ? 'selected' : '' }}>Patient (Looking for
                            Care)</option>
                        <option value="nurse" {{ old('role') == 'nurse' ? 'selected' : '' }}>Nurse (Providing Care)
                        </option>
                    </select>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-slate-200 mb-2">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition"
                        placeholder="Create a password">
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-200 mb-2">Confirm
                        Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        autocomplete="new-password"
                        class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 transition"
                        placeholder="Confirm your password">
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3 px-4 bg-gradient-to-r from-purple-600 to-purple-500 hover:from-purple-500 hover:to-purple-400 text-white font-semibold rounded-lg shadow-lg shadow-purple-600/30 transition duration-200 transform hover:scale-[1.02]">
                    Create Account
                </button>
            </form>

            <!-- Login Link -->
            <div class="mt-6 text-center">
                <p class="text-slate-400 text-sm">
                    Already have an account?
                    <a href="{{ route('login') }}"
                        class="text-purple-400 hover:text-purple-300 font-semibold transition">
                        Sign in here
                    </a>
                </p>
            </div>
        </div>

        <!-- Role Info -->
        <div class="mt-6 grid grid-cols-2 gap-4">
            <div class="p-4 bg-slate-900/40 backdrop-blur-sm rounded-lg border border-purple-500/20">
                <div class="text-purple-400 font-semibold text-sm mb-1">👤 Patient</div>
                <p class="text-slate-400 text-xs">Find qualified nurses for your care needs</p>
            </div>
            <div class="p-4 bg-slate-900/40 backdrop-blur-sm rounded-lg border border-teal-500/20">
                <div class="text-teal-400 font-semibold text-sm mb-1">👨‍⚕️ Nurse</div>
                <p class="text-slate-400 text-xs">Connect with patients who need your expertise</p>
            </div>
        </div>
    </div>
</body>

</html>