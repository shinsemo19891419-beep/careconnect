<x-nurse-layout>
    <div class="py-12 px-6">
        <!-- Header -->
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-white">Find Patients</h1>
                <p class="text-slate-400 mt-1">Patients looking for care in your area.</p>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10 max-w-7xl mx-auto">
            <!-- Profile Status -->
            <div
                class="relative overflow-hidden rounded-2xl p-6 group hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-rose-500/20 to-pink-500/20 backdrop-blur-md border border-white/10">
                </div>
                <div
                    class="absolute -right-6 -top-6 w-32 h-32 bg-rose-500/30 rounded-full blur-3xl group-hover:bg-rose-500/50 transition-all duration-500">
                </div>

                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-rose-200 text-sm font-medium mb-1">Profile Status</div>
                            <div class="text-3xl font-bold text-white mb-2 tracking-tight">
                                @if($stats['isVerified'])
                                    Active
                                @else
                                    Pending
                                @endif
                            </div>
                        </div>
                        <div
                            class="p-3 bg-white/10 rounded-xl backdrop-blur-sm border border-white/10 group-hover:rotate-12 transition-transform duration-300">
                            <svg class="w-8 h-8 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-rose-300 mt-2">
                        @if($stats['isVerified'])
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            Verified & Active
                        @else
                            <span class="text-rose-200">Complete verification</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <a href="{{ route('messages.index') }}"
                class="relative overflow-hidden rounded-2xl p-6 group hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl block">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-blue-500/20 to-indigo-500/20 backdrop-blur-md border border-white/10">
                </div>
                <div
                    class="absolute -right-6 -top-6 w-32 h-32 bg-blue-500/30 rounded-full blur-3xl group-hover:bg-blue-500/50 transition-all duration-500">
                </div>

                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-blue-200 text-sm font-medium mb-1">Messages</div>
                            <div class="text-3xl font-bold text-white mb-2 tracking-tight">
                                {{ $stats['unreadMessagesCount'] }}
                            </div>
                        </div>
                        <div
                            class="p-3 bg-white/10 rounded-xl backdrop-blur-sm border border-white/10 group-hover:rotate-12 transition-transform duration-300">
                            <div class="relative">
                                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                    </path>
                                </svg>
                                @if($stats['unreadMessagesCount'] > 0)
                                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                                        <span
                                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-blue-300 mt-2">
                        @if($stats['unreadMessagesCount'] > 0)
                            <span class="text-blue-200 font-semibold">New messages</span>
                        @else
                            <span>All caught up</span>
                        @endif
                    </div>
                </div>
            </a>

            <!-- Average Rating -->
            <div
                class="relative overflow-hidden rounded-2xl p-6 group hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-amber-500/20 to-yellow-500/20 backdrop-blur-md border border-white/10">
                </div>
                <div
                    class="absolute -right-6 -top-6 w-32 h-32 bg-amber-500/30 rounded-full blur-3xl group-hover:bg-amber-500/50 transition-all duration-500">
                </div>

                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-amber-200 text-sm font-medium mb-1">Your Rating</div>
                            <div class="text-3xl font-bold text-white mb-2 tracking-tight flex items-center gap-2">
                                {{ $stats['averageRating'] }}
                                <svg class="w-6 h-6 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div
                            class="p-3 bg-white/10 rounded-xl backdrop-blur-sm border border-white/10 group-hover:rotate-12 transition-transform duration-300">
                            <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-amber-300 mt-2">
                        @if($stats['isVerified'])
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            Verified Profile
                        @else
                            <span class="text-amber-200">Complete verification</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- MY PROFILE SECTION -->
        @if(auth()->user()->nurseProfile)
            @php
                $profile = auth()->user()->nurseProfile;
            @endphp
            <div class="mb-10 max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-white">My Profile</h2>
                    <a href="{{ route('nurse.profile.edit', $profile->id) }}"
                        class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Edit Profile
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left: Identity Card -->
                    <div class="lg:col-span-1">
                        <div
                            class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-purple-500/20 to-pink-500/20 backdrop-blur-md border border-white/10">
                            <div class="text-center">
                                <div
                                    class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-purple-400 to-pink-500 p-1 mb-4">
                                    <div
                                        class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center text-3xl font-bold text-white">
                                        {{ substr($profile->full_name ?? 'N', 0, 1) }}
                                    </div>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-1">{{ $profile->full_name ?? 'Your Name' }}</h3>
                                <p class="text-purple-300 text-sm mb-4">
                                    {{ $profile->profile_headline ?? 'Professional Nurse' }}</p>

                                <div class="flex justify-center gap-2 mb-4">
                                    @if($profile->is_verified)
                                        <span class="px-2 py-1 bg-green-500/20 text-green-300 rounded-full text-xs font-bold">✓
                                            Verified</span>
                                    @endif
                                    @if($profile->is_active)
                                        <span
                                            class="px-2 py-1 bg-purple-500/20 text-purple-300 rounded-full text-xs font-bold">Active</span>
                                    @endif
                                </div>

                                <div class="border-t border-white/10 pt-4 grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <p class="text-slate-400">Rating</p>
                                        <p class="text-white font-bold">⭐
                                            {{ number_format($profile->average_rating ?? 0, 1) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-400">Experience</p>
                                        @php
                                            $totalYears = 0;
                                            foreach (($profile->work_history ?? []) as $work) {
                                                $totalYears += $work['years'] ?? 0;
                                            }
                                        @endphp
                                        <p class="text-white font-bold">{{ $totalYears }}+ Years</p>
                                    </div>
                                </div>

                                <div class="border-t border-white/10 mt-4 pt-4 text-left space-y-2">
                                    <div class="flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                        <span class="text-slate-300">{{ $profile->phone_number ?? 'Not provided' }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span class="text-slate-300">{{ $profile->city ?? 'City' }},
                                            {{ $profile->state ?? 'State' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Profile Details -->
                    <div class="lg:col-span-2 space-y-4">
                        <!-- About -->
                        @if($profile->written_bio)
                            <div
                                class="relative overflow-hidden rounded-2xl p-6 bg-slate-800/50 backdrop-blur-md border border-white/10">
                                <h4 class="text-purple-400 font-semibold mb-2">About Me</h4>
                                <p class="text-slate-300 text-sm leading-relaxed">{{ $profile->written_bio }}</p>
                            </div>
                        @endif

                        <!-- Professional Info -->
                        <div
                            class="relative overflow-hidden rounded-2xl p-6 bg-slate-800/50 backdrop-blur-md border border-white/10">
                            <h4 class="text-purple-400 font-semibold mb-3">Professional Background</h4>

                            @if($profile->specializations && count($profile->specializations) > 0)
                                <div class="mb-3">
                                    <p class="text-slate-400 text-xs mb-2">Specializations</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($profile->specializations as $spec)
                                            <span
                                                class="px-2 py-1 bg-purple-500/20 text-purple-300 rounded text-xs">{{ $spec }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($profile->credentials_licenses && count($profile->credentials_licenses) > 0)
                                <div class="mb-3">
                                    <p class="text-slate-400 text-xs mb-2">Credentials</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($profile->credentials_licenses as $cred)
                                            <span
                                                class="px-2 py-1 bg-emerald-500/20 text-emerald-300 rounded text-xs">{{ $cred }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($profile->languages && count($profile->languages) > 0)
                                <div>
                                    <p class="text-slate-400 text-xs mb-2">Languages</p>
                                    <p class="text-slate-300 text-sm">{{ implode(', ', $profile->languages) }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Rates -->
                        <div
                            class="relative overflow-hidden rounded-2xl p-6 bg-slate-800/50 backdrop-blur-md border border-white/10">
                            <h4 class="text-purple-400 font-semibold mb-3">My Rates</h4>
                            <div class="grid grid-cols-3 gap-4 text-sm">
                                @if($profile->base_rate_hourly_min && $profile->base_rate_hourly_max)
                                    <div>
                                        <p class="text-slate-400 text-xs">Hourly</p>
                                        <p class="text-white font-semibold">₹{{ $profile->base_rate_hourly_min }} -
                                            ₹{{ $profile->base_rate_hourly_max }}</p>
                                    </div>
                                @endif
                                @if($profile->base_rate_daily_min && $profile->base_rate_daily_max)
                                    <div>
                                        <p class="text-slate-400 text-xs">Daily</p>
                                        <p class="text-white font-semibold">₹{{ $profile->base_rate_daily_min }} -
                                            ₹{{ $profile->base_rate_daily_max }}</p>
                                    </div>
                                @endif
                                @if($profile->base_rate_live_in_min && $profile->base_rate_live_in_max)
                                    <div>
                                        <p class="text-slate-400 text-xs">Live-in</p>
                                        <p class="text-white font-semibold">₹{{ $profile->base_rate_live_in_min }} -
                                            ₹{{ $profile->base_rate_live_in_max }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Search Bar -->
        <div class="mb-10 max-w-3xl mx-auto relative z-10">
            <form action="{{ route('nurse.dashboard') }}" method="GET" class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400 group-focus-within:text-primary-400 transition-colors"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="block w-full pl-12 pr-4 py-4 border-none rounded-2xl bg-white/5 backdrop-blur-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500/50 transition-all shadow-lg hover:bg-white/10"
                    placeholder="Search patients by name, need, location...">
                <button type="submit"
                    class="absolute inset-y-2 right-2 px-6 bg-primary-600 hover:bg-primary-500 text-white rounded-xl font-medium transition-colors shadow-lg shadow-primary-500/20">
                    Search
                </button>
            </form>

        </div>

        <!-- Feed Container -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-7xl mx-auto">
            @forelse($patients as $index => $patient)
                @if(isset($patient->patientProfile) && $patient->patientProfile)
                    @php
                        $profile = $patient->patientProfile;
                    @endphp
                    <div
                        class="glass-panel rounded-2xl overflow-hidden shadow-2xl hover:shadow-primary-500/10 transition-all duration-300 bg-slate-800/50 backdrop-blur-md border border-white/5">
                        <!-- Header -->
                        <div class="p-4 flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-slate-700 border-2 border-primary-500 p-0.5">
                                    <div
                                        class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center overflow-hidden">
                                        @if(empty($patient->profile_photo_url) || str_contains($patient->profile_photo_url, 'ui-avatars'))
                                            @php
                                                // Deterministic placeholder based on name length to be consistent
                                                $placeholders = [
                                                    'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&h=200&fit=crop',
                                                    'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop',
                                                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&h=200&fit=crop',
                                                    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop',
                                                    'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&h=200&fit=crop',
                                                ];
                                                $pIndex = strlen($profile->patient_full_name ?? $patient->name) % count($placeholders);
                                            @endphp
                                            <img src="{{ $placeholders[$pIndex] }}" class="w-full h-full object-cover">
                                        @else
                                            <img src="{{ $patient->profile_photo_url }}" class="w-full h-full object-cover"
                                                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($profile->patient_full_name ?? $patient->name) }}&background=random';">
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <div class="font-bold text-sm text-white flex items-center gap-1">
                                        {{ $profile->patient_full_name ?? $patient->name }}
                                    </div>
                                    <div class="text-slate-400 text-xs truncate max-w-[150px]">
                                        {{ $profile->city ?? 'Location' }}, {{ $profile->state ?? 'Kerala' }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-primary-400 font-bold text-sm">{{ $patient->matchPercentage ?? 50 }}%
                                Match</div>
                        </div>

                        <!-- Image/Content -->
                        <div class="aspect-video bg-slate-800 relative group overflow-hidden">
                            @php
                                $patientImages = [
                                    'https://images.unsplash.com/photo-1581579438747-1dc8d17bbce4?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1536640712-4d4c36ff0e4e?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1544243642-125026c48325?w=800&h=600&fit=crop',
                                ];
                                $imageIndex = $index % count($patientImages);
                            @endphp
                            <img src="{{ $patientImages[$imageIndex] }}" alt="Patient" referrerpolicy="no-referrer"
                                class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x600/1e293b/475569?text=Patient+Care';">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/90 to-transparent flex flex-col justify-end p-6">
                                <div class="flex gap-2 mb-2 flex-wrap">
                                    <span class="px-2 py-1 rounded-md bg-white/10 text-xs backdrop-blur-md text-white">
                                        {{ $profile->service_type ?? 'Full Time' }}
                                    </span>
                                </div>
                                <p class="text-sm text-slate-200 line-clamp-2">
                                    {{ Str::limit($profile->description ?? 'Seeking care assistance.', 100) }}
                                </p>

                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="p-4 grid grid-cols-2 gap-3 border-t border-white/5">
                            <a href="{{ route('messages.show', $patient->id) }}"
                                class="flex items-center justify-center gap-2 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-semibold transition-colors text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                    </path>
                                </svg>
                                Message
                            </a>
                            <a href="{{ route('nurse.patient.show', $profile->id) }}"
                                class="flex items-center justify-center gap-2 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-white font-semibold transition-colors text-sm border border-white/10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                View Profile
                            </a>
                        </div>
                    </div>
                @endif
            @empty
                <div class="col-span-full text-center py-20 text-slate-400">
                    <p>No patients found matching your criteria.</p>
                </div>
            @endforelse
        </div>

    </div>
</x-nurse-layout>