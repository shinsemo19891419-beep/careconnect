<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CareConnect AI - Intelligent Home Care</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        secondary: {
                            50: '#fdf4ff',
                            100: '#fae8ff',
                            200: '#f5d0fe',
                            300: '#f0abfc',
                            400: '#e879f9',
                            500: '#d946ef',
                            600: '#c026d3',
                            700: '#a21caf',
                            800: '#86198f',
                            900: '#701a75',
                        }
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .hero-pattern {
            background-color: #0f172a;
            background-image:
                radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.15) 0, transparent 50%),
                radial-gradient(at 100% 0%, rgba(217, 70, 239, 0.15) 0, transparent 50%),
                radial-gradient(at 100% 100%, rgba(14, 165, 233, 0.15) 0, transparent 50%),
                radial-gradient(at 0% 100%, rgba(217, 70, 239, 0.15) 0, transparent 50%);
            background-attachment: fixed;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-5px);
        }

        .text-glow {
            text-shadow: 0 0 20px rgba(217, 70, 239, 0.5);
        }

        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
</head>

<body class="antialiased text-white bg-slate-900">
    <div class="min-h-screen hero-pattern overflow-x-hidden">
        <!-- Navigation -->
        <nav class="fixed w-full z-50 backdrop-blur-md bg-slate-900/50 border-b border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-bold text-2xl tracking-tight text-white">CareConnect <span
                                class="text-secondary-400">AI</span></span>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#" class="text-slate-300 hover:text-white font-medium transition">Dashboard</a>

                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                    class="text-slate-300 hover:text-white font-medium transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}"
                                    class="text-slate-300 hover:text-white font-medium transition">Login</a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <main class="relative isolate">
            <!-- Hero Section -->
            <section class="min-h-screen flex items-center justify-center pt-20 relative overflow-hidden">
                <!-- Background ambient glow -->
                <div
                    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary-500/20 rounded-full blur-[120px] pointer-events-none">
                </div>

                <div class="text-center px-6 relative z-10 max-w-4xl mx-auto space-b-8">
                    <h1 class="text-6xl md:text-8xl font-bold tracking-tight mb-4">
                        CareConnect <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-secondary-400 to-primary-400">AI</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-slate-300 mb-8 max-w-2xl mx-auto leading-relaxed">
                        The Future of Compassionate Care.<br>
                        AI-Powered Matching for Certified Nurses & Families.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mt-12">
                        <a href="{{ route('register', ['role' => 'patient']) }}"
                            class="px-8 py-4 rounded-full bg-gradient-to-r from-secondary-500 to-primary-500 text-white font-bold text-lg hover:shadow-lg hover:shadow-secondary-500/25 transition-all transform hover:scale-105">
                            Get Started
                        </a>
                        <a href="#about"
                            class="px-8 py-4 rounded-full border border-white/20 hover:bg-white/5 text-white font-semibold text-lg transition-all backdrop-blur-sm">
                            Learn More
                        </a>
                    </div>
                    <div class="mt-16 animate-bounce text-slate-500 text-sm">
                        SCROLL <br> ↓
                    </div>
                </div>
            </section>

            <!-- About Section -->
            <section id="about" class="py-24 relative">
                <div class="max-w-4xl mx-auto px-6 text-center">
                    <h2 class="text-4xl md:text-5xl font-bold mb-8">About CareConnect AI</h2>
                    <p
                        class="text-lg text-slate-300 leading-relaxed max-w-3xl mx-auto bg-slate-800/30 p-8 rounded-2xl border border-white/5 backdrop-blur-sm">
                        Finding trusted home healthcare is difficult. CareConnect AI solves this by intelligently
                        matching patients with qualified nurses through a smart algorithm that considers medical needs,
                        location, availability, and budget. The platform also features secure messaging between patients
                        and nurses, and a built-in tool for tracking patient health vitals in real time.
                    </p>
                </div>
            </section>

            <!-- Features Section -->
            <section class="py-24 relative">
                <div class="max-w-7xl mx-auto px-6">
                    <h2 class="text-4xl md:text-5xl font-bold text-center mb-16">Our Features</h2>
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- AI Matching -->
                        <div class="glass-card p-8 rounded-2xl text-center group">
                            <div
                                class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                                🤖
                            </div>
                            <h3 class="text-xl font-bold text-secondary-400 mb-3">AI Matching</h3>
                            <p class="text-slate-400 text-sm leading-relaxed">
                                Smart algorithms to find the perfect nurse-patient fit based on medical needs and
                                personality.
                            </p>
                        </div>

                        <!-- Verified Professionals -->
                        <div class="glass-card p-8 rounded-2xl text-center group">
                            <div
                                class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-blue-500/20 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                                🛡️
                            </div>
                            <h3 class="text-xl font-bold text-blue-400 mb-3">Verified Professionals</h3>
                            <p class="text-slate-400 text-sm leading-relaxed">
                                All caregivers are rigorously vetted, certified, and background-checked for your safety.
                            </p>
                        </div>

                        <!-- Real-time Tracking -->
                        <div class="glass-card p-8 rounded-2xl text-center group">
                            <div
                                class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-green-500/20 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                                📊
                            </div>
                            <h3 class="text-xl font-bold text-secondary-400 mb-3">Real-time Tracking</h3>
                            <p class="text-slate-400 text-sm leading-relaxed">
                                Monitor health updates, medication logs, and care routines instantly from anywhere.
                            </p>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Role Selection Section -->
            <section class="py-24 relative overflow-hidden">
                <div class="absolute inset-0 bg-primary-900/10 skew-y-3 transform origin-top-left -z-10"></div>

                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center mb-16">
                        <h2 class="text-4xl md:text-5xl font-bold mb-4">Experience CareConnect AI</h2>
                        <p class="text-slate-400">Select a role to demo the platform</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                        <!-- Patient/Family Card -->
                        <div
                            class="glass-card p-10 rounded-3xl text-center hover:bg-white/5 transition border-t-4 border-secondary-500">
                            <div
                                class="w-24 h-24 mx-auto mb-6 rounded-full bg-slate-700/50 flex items-center justify-center text-4xl">
                                👪
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Patient or Family</h3>
                            <p class="text-slate-400 mb-8">I am looking for care for myself or a loved one.</p>
                            <a href="{{ route('register', ['role' => 'patient']) }}"
                                class="inline-block w-full py-3 rounded-xl bg-gradient-to-r from-secondary-500 to-pink-500 text-white font-bold hover:shadow-lg transition-all">
                                Continue as Family
                            </a>
                        </div>

                        <!-- Nurse/Caregiver Card -->
                        <div
                            class="glass-card p-10 rounded-3xl text-center hover:bg-white/5 transition border-t-4 border-primary-500">
                            <div
                                class="w-24 h-24 mx-auto mb-6 rounded-full bg-slate-700/50 flex items-center justify-center text-4xl">
                                👩‍⚕️
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Nurse or Caregiver</h3>
                            <p class="text-slate-400 mb-8">I am a certified professional looking to provide care.</p>
                            <a href="{{ route('register', ['role' => 'nurse']) }}"
                                class="inline-block w-full py-3 rounded-xl bg-gradient-to-r from-primary-500 to-purple-500 text-white font-bold hover:shadow-lg transition-all">
                                Continue as Nurse
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Support Section -->
            <section class="py-24 relative bg-slate-900/50">
                <div class="max-w-7xl mx-auto px-6">
                    <h2 class="text-4xl md:text-5xl font-bold text-center mb-16">How We Support You</h2>

                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- For Patients -->
                        <div class="glass-card p-8 rounded-2xl border-l-4 border-secondary-500">
                            <h3 class="text-2xl font-bold mb-6">For Patients & Families</h3>
                            <ul class="space-y-4">
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-slate-300">Find care in minutes, not days.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-slate-300">Transparent pricing and profiles.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-slate-300">Direct communication with caregivers.</span>
                                </li>
                            </ul>
                        </div>

                        <!-- For Nurses -->
                        <div class="glass-card p-8 rounded-2xl border-l-4 border-primary-500">
                            <h3 class="text-2xl font-bold mb-6">For Nurses & Caregivers</h3>
                            <ul class="space-y-4">
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-slate-300">Flexible scheduling and fair pay.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-slate-300">Access to a wide network of families.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-slate-300">Tools to manage patient health records easily.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-white/5 bg-slate-900/80 backdrop-blur-xl mt-12">
            <div
                class="max-w-7xl mx-auto py-12 px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-slate-500 text-sm">© 2026 CareConnect AI. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="text-slate-500 hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="text-slate-500 hover:text-white transition">Terms of Service</a>
                    <a href="#" class="text-slate-500 hover:text-white transition">Support</a>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>