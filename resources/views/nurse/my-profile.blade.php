<x-nurse-layout>
    <div class="py-12 px-6">
        <!-- Header -->
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-white">My Profile</h1>
                <p class="text-slate-400 mt-1">View and manage your professional nursing profile</p>
            </div>
            @if(auth()->user()->nurseProfile)
                <a href="{{ route('nurse.profile.edit', auth()->user()->nurseProfile->id) }}"
                    class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg shadow-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    Edit Profile
                </a>
            @endif
        </header>

        @if(auth()->user()->nurseProfile)
            @php
                $profile = auth()->user()->nurseProfile;
            @endphp

            <div class="max-w-7xl mx-auto">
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
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        <span class="text-slate-400 text-xs">Joined {{ $profile->created_at->diffForHumans() }}</span>
                                    </div>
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
        @else
            <div class="max-w-2xl mx-auto text-center py-12">
                <div class="bg-slate-800/50 rounded-2xl p-8 border border-white/10">
                    <svg class="w-16 h-16 mx-auto text-slate-400 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <h3 class="text-xl font-bold text-white mb-2">No Profile Found</h3>
                    <p class="text-slate-400 mb-6">You haven't created your nurse profile yet.</p>
                    <a href="{{ route('nurse.profile.create') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition-all">
                        Create Profile
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-nurse-layout>