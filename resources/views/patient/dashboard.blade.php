<x-patient-layout>
    <div class="py-12 px-6">
        <!-- Header -->
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-white">Find your Caregiver</h1>
                <p class="text-slate-400 mt-1">Showing recommended nurses based on your profile.</p>
            </div>
            <div>
                <a href="{{ route('patient.dashboard', ['action' => 'match']) }}"
                    class="bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-primary-500/20 transition-all flex items-center gap-2 transform hover:scale-105">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Find My Match
                </a>
            </div>
        </header>

        <!-- Stats Grid -->
        <!-- Clinical Decision Support System (CDSS) -->


        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 max-w-7xl mx-auto">
            <!-- Care Status -->
            <div
                class="relative overflow-hidden rounded-[2rem] p-6 group transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_20px_40px_-15px_rgba(225,29,72,0.4)] border border-rose-500/10 bg-[#482e35]">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-rose-500/10 via-transparent to-transparent opacity-50 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div
                    class="absolute -right-10 -top-10 w-40 h-40 bg-rose-500/20 rounded-full blur-3xl group-hover:bg-rose-500/40 transition-all duration-700 group-hover:scale-150">
                </div>

                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-rose-200 text-sm font-medium mb-1">Care Status</div>
                            <div class="text-3xl font-bold text-white mb-2 tracking-tight">{{ $stats['careStatus'] }}
                            </div>
                        </div>
                        <div
                            class="p-4 bg-white/5 rounded-2xl backdrop-blur-xl border border-white/5 group-hover:scale-110 group-hover:bg-white/10 transition-all duration-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)]">
                            <svg class="w-8 h-8 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-rose-300 mt-2">
                        <span
                            class="w-2 h-2 rounded-full bg-rose-500 animate-pulse shadow-[0_0_10px_rgba(244,63,94,0.5)]"></span>
                        Active Monitoring
                    </div>
                </div>
            </div>

            <!-- Health Records -->
            <div
                class="relative overflow-hidden rounded-[2rem] p-6 group transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_20px_40px_-15px_rgba(16,185,129,0.4)] border border-emerald-500/10 bg-[#1a3b32]">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 via-transparent to-transparent opacity-50 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div
                    class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-500/20 rounded-full blur-3xl group-hover:bg-emerald-500/40 transition-all duration-700 group-hover:scale-150">
                </div>

                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-emerald-200 text-sm font-medium mb-1">Health Records</div>
                            <div class="text-3xl font-bold text-white mb-2 tracking-tight">
                                {{ $stats['healthRecordsCount'] }}
                            </div>
                        </div>
                        <div
                            class="p-4 bg-white/5 rounded-2xl backdrop-blur-xl border border-white/5 group-hover:scale-110 group-hover:bg-white/10 transition-all duration-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)]">
                            <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-emerald-300 mt-2">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Up to date
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <a href="{{ route('messages.index') }}"
                class="relative overflow-hidden rounded-[2rem] p-6 group transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_20px_40px_-15px_rgba(59,130,246,0.4)] border border-blue-500/10 bg-[#273256] block">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-blue-500/10 via-transparent to-transparent opacity-50 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div
                    class="absolute -right-10 -top-10 w-40 h-40 bg-blue-500/20 rounded-full blur-3xl group-hover:bg-blue-500/40 transition-all duration-700 group-hover:scale-150">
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
                            class="p-4 bg-white/5 rounded-2xl backdrop-blur-xl border border-white/5 group-hover:scale-110 group-hover:bg-white/10 transition-all duration-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)]">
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
                </div>
            </a>

            <!-- Active Assignments -->
            <div
                class="relative overflow-hidden rounded-[2rem] p-6 group transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_20px_40px_-15px_rgba(168,85,247,0.4)] border border-purple-500/10 bg-[#3a2756]">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-transparent to-transparent opacity-50 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div
                    class="absolute -right-10 -top-10 w-40 h-40 bg-purple-500/20 rounded-full blur-3xl group-hover:bg-purple-500/40 transition-all duration-700 group-hover:scale-150">
                </div>

                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-purple-200 text-sm font-medium mb-1">Active Caregivers</div>
                            <div class="text-3xl font-bold text-white mb-2 tracking-tight">
                                {{ isset($activeAssignments) ? $activeAssignments->count() : 0 }}
                            </div>
                        </div>
                        <div
                            class="p-4 bg-white/5 rounded-2xl backdrop-blur-xl border border-white/5 group-hover:scale-110 group-hover:bg-white/10 transition-all duration-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)]">
                            <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    @if(isset($activeAssignments) && $activeAssignments->count() > 0)
                        <div class="mt-4 space-y-3">
                            @foreach($activeAssignments as $assignment)
                                <div
                                    class="relative bg-slate-900/50 rounded-lg p-3 border border-white/5 flex items-center gap-3 group/item overflow-hidden transition-all hover:bg-slate-900/70">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <div
                                            class="w-10 h-10 shrink-0 rounded-full bg-slate-700 flex items-center justify-center text-sm font-bold text-white shadow-lg shadow-purple-500/10">
                                            {{ substr($assignment->nurseProfile->full_name ?? 'N', 0, 1) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <a href="{{ route('nurse.profile.show', $assignment->nurseProfile->id) }}"
                                                class="block text-white text-sm font-semibold hover:text-purple-400 transition-colors truncate"
                                                title="View Profile">
                                                {{ $assignment->nurseProfile->full_name ?? 'Nurse' }}
                                            </a>
                                            <span class="text-xs text-slate-400 truncate block">Caregiver</span>
                                        </div>
                                    </div>

                                    <div
                                        class="absolute right-0 top-0 bottom-0 flex items-center gap-1 px-2 bg-gradient-to-l from-slate-900 via-slate-900/95 to-transparent translate-x-full group-hover/item:translate-x-0 transition-transform duration-300">



                                        <form action="{{ route('agreements.create', $assignment->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="p-2 bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-400 hover:text-indigo-300 rounded-lg transition-colors shadow-lg"
                                                title="Service Agreement">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </button>
                                        </form>

                                        <form action="{{ route('assignments.update', $assignment->id) }}" method="POST"
                                            onsubmit="return confirm('End this assignment?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit"
                                                class="p-2 bg-red-500/10 hover:bg-red-500/20 text-red-500 hover:text-red-400 rounded-lg transition-colors shadow-lg"
                                                title="End Assignment">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-xs text-purple-300 mt-2">
                            <span>No active caregivers</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Nurse Interest Requests -->
        @if(isset($nurseInterestRequests) && $nurseInterestRequests->count() > 0)
            <div class="mb-10 max-w-7xl mx-auto">
                <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Nurses Interested in Your Care
                    <span
                        class="ml-2 px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold border border-emerald-500/30">
                        {{ $nurseInterestRequests->count() }} New
                    </span>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($nurseInterestRequests as $interest)
                        <div
                            class="bg-slate-800/80 backdrop-blur-md border border-emerald-500/30 rounded-2xl p-6 shadow-xl relative overflow-hidden group">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-transparent pointer-events-none">
                            </div>

                            <div class="flex items-center gap-4 mb-4 relative z-10">
                                <div
                                    class="w-14 h-14 rounded-full bg-slate-700/50 border-2 border-emerald-500/30 flex items-center justify-center text-lg font-bold text-white shadow-inner overflow-hidden">
                                    @if($interest->nurseProfile && $interest->nurseProfile->profile_picture)
                                        <img src="{{ asset($interest->nurseProfile->profile_picture) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        {{ substr($interest->nurseProfile->full_name ?? 'N', 0, 1) }}
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-white font-bold text-lg">
                                        {{ $interest->nurseProfile->full_name ?? 'Nurse' }}
                                    </h3>
                                    <div class="flex items-center gap-2 text-xs text-emerald-400/80 mt-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                            </path>
                                        </svg>
                                        <span>Expressed interest {{ $interest->created_at->diffForHumans() }}</span>
                                    </div>
                                    @if($interest->nurseProfile)
                                        <div class="text-xs text-slate-400 mt-1">
                                            {{ $interest->nurseProfile->city ?? '' }}{{ $interest->nurseProfile->state ? ', ' . $interest->nurseProfile->state : '' }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Nurse Quick Info -->
                            @if($interest->nurseProfile)
                                <div class="flex gap-2 mb-4 flex-wrap relative z-10">
                                    @if($interest->nurseProfile->is_verified)
                                        <span
                                            class="px-2 py-1 rounded-md bg-emerald-500/20 text-emerald-300 text-xs border border-emerald-500/20 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            Verified
                                        </span>
                                    @endif
                                    @if($interest->nurseProfile->average_rating)
                                        <span
                                            class="px-2 py-1 rounded-md bg-amber-500/20 text-amber-300 text-xs border border-amber-500/20 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                </path>
                                            </svg>
                                            {{ number_format($interest->nurseProfile->average_rating, 1) }}
                                        </span>
                                    @endif
                                    @if($interest->nurseProfile->hourly_rate)
                                        <span
                                            class="px-2 py-1 rounded-md bg-blue-500/20 text-blue-300 text-xs border border-blue-500/20">
                                            ₹{{ $interest->nurseProfile->hourly_rate }}/hr
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <div class="flex gap-3 relative z-10">
                                <form action="{{ route('assignments.update', $interest->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit"
                                        class="w-full py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white font-semibold rounded-xl shadow-lg shadow-emerald-500/20 transition-all flex items-center justify-center gap-2 transform hover:scale-[1.02]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Accept
                                    </button>
                                </form>
                                <form action="{{ route('assignments.update', $interest->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit"
                                        class="w-full py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-300 font-semibold rounded-xl transition-all flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Decline
                                    </button>
                                </form>
                                @if($interest->nurseProfile)
                                    <a href="{{ route('nurse.profile.show', $interest->nurseProfile->id) }}"
                                        class="py-2.5 px-4 bg-white/5 hover:bg-white/10 text-white rounded-xl transition-all flex items-center justify-center border border-white/10"
                                        title="View Profile">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Search Bar -->
        <div class="mb-10 max-w-3xl mx-auto relative z-10">
            <form action="{{ route('patient.dashboard') }}" method="GET" class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400 group-focus-within:text-primary-400 transition-colors"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="block w-full pl-12 pr-4 py-4 border-none rounded-2xl bg-white/5 backdrop-blur-xl text-white placeholder-slate-400 focus:ring-2 focus:ring-primary-500/50 transition-all shadow-lg hover:bg-white/10"
                    placeholder="Search by name, specialization, location...">
                <button type="submit"
                    class="absolute inset-y-2 right-2 px-6 bg-primary-600 hover:bg-primary-500 text-white rounded-xl font-medium transition-colors shadow-lg shadow-primary-500/20">
                    Search
                </button>
            </form>

        </div>

        <!-- Feed Container -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-7xl mx-auto">
            @forelse($nurses as $index => $nurse)
                @if(isset($nurse->nurseProfile) && $nurse->nurseProfile)
                    @php
                        $profile = $nurse->nurseProfile;
                    @endphp
                    <div
                        class="glass-panel group rounded-2xl shadow-2xl hover:shadow-primary-500/10 transition-all duration-300 bg-slate-800/50 backdrop-blur-md border border-white/5 hover:z-50 relative">
                        <!-- Header -->
                        <div class="p-4 flex items-start justify-between rounded-t-2xl">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-slate-700 border-2 border-primary-500 p-0.5 overflow-hidden">
                                    @if($profile->profile_picture)
                                        <img src="{{ asset($profile->profile_picture) }}" class="w-full h-full object-cover"
                                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($profile->full_name ?? $nurse->name) }}&background=random';">
                                    @else
                                        @php
                                            // Deterministic placeholder based on name length
                                            $placeholders = [
                                                'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=200&h=200&fit=crop', // Female Nurse
                                                'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=200&h=200&fit=crop', // Female Nurse
                                                'https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=200&h=200&fit=crop', // Male Nurse
                                                'https://images.unsplash.com/photo-1516574187841-693083f049ce?w=200&h=200&fit=crop', // Male Nurse
                                                'https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=200&h=200&fit=crop', // Male Nurse
                                            ];
                                            $nIndex = strlen($profile->full_name ?? $nurse->name) % count($placeholders);
                                        @endphp
                                        <img src="{{ $placeholders[$nIndex] }}" class="w-full h-full object-cover">
                                    @endif
                                </div>

                                <div>
                                    <div class="font-bold text-sm text-white flex items-center gap-1">
                                        {{ $profile->full_name ?? $nurse->name }}
                                        @if($profile->is_verified)
                                            <svg class="w-4 h-4 text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="mt-1">
                                        <x-active-status :user="$nurse" :showText="true" size="small" />
                                    </div>
                                    <div class="text-slate-400 text-xs truncate mt-1">
                                        {{ $profile->city ?? 'Location' }}, {{ $profile->state ?? 'Kerala' }}
                                    </div>
                                </div>
                            </div>
                            <div class="relative group/tooltip z-20">
                                <div class="text-primary-400 font-bold text-sm cursor-help flex items-center gap-1">
                                    {{ $nurse->matchPercentage ?? 0 }}% Match
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div
                                    class="absolute right-0 top-full mt-2 w-80 bg-slate-900 border border-white/10 rounded-xl p-4 shadow-xl opacity-0 invisible group-hover/tooltip:opacity-100 group-hover/tooltip:visible transition-all z-50">
                                    <h4 class="text-white font-bold mb-3 border-b border-white/10 pb-2">Match Compatibility</h4>
                                    @if(isset($nurse->matchInsights))
                                        <div class="space-y-3">
                                            @foreach($nurse->matchInsights as $key => $insight)
                                                <div>
                                                    <div class="flex justify-between text-xs mb-1">
                                                        <span class="text-slate-300 font-medium">{{ $insight['label'] }}</span>
                                                        <span
                                                            class="{{ $insight['score'] >= 80 ? 'text-emerald-400' : ($insight['score'] >= 50 ? 'text-amber-400' : 'text-rose-400') }} font-bold">
                                                            {{ $insight['score'] }}%
                                                        </span>
                                                    </div>
                                                    <div class="h-1.5 bg-slate-800 rounded-full overflow-hidden mb-1">
                                                        <div class="h-full {{ $insight['score'] >= 80 ? 'bg-emerald-500' : ($insight['score'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }} rounded-full"
                                                            style="width: {{ $insight['score'] }}%"></div>
                                                    </div>
                                                    <p class="text-[10px] text-slate-400 leading-tight">
                                                        {{ $insight['description'] }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-slate-400">Detailed insights unavailable for this profile.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Image/Content -->
                        <div class="aspect-video bg-slate-800 relative group overflow-hidden">
                            @php
                                $nurseImages = [
                                    'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1532938911079-1da2dd17ff91?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1527613426441-4da17471bc6e?w=800&h=600&fit=crop',
                                    'https://images.unsplash.com/photo-1581056771107-24ca5f033842?w=800&h=600&fit=crop',
                                ];
                                $imageIndex = $index % count($nurseImages);
                            @endphp
                            @php
                                $mainImage = $profile->profile_picture ? asset($profile->profile_picture) : $nurseImages[$imageIndex];
                            @endphp
                            <img src="{{ $mainImage }}" alt="Nurse" referrerpolicy="no-referrer"
                                class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"
                                onerror="this.onerror=null; this.src='https://placehold.co/800x600/1e293b/475569?text=Nurse+Profile';">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/90 to-transparent flex flex-col justify-end p-6">
                                <div class="flex gap-2 mb-2 flex-wrap">
                                    @php
                                        $specs = $profile->specializations;
                                        if (is_string($specs)) {
                                            $specs = json_decode($specs, true);
                                        }
                                    @endphp
                                    @if($specs && is_array($specs) && count($specs) > 0)
                                        @foreach(array_slice($specs, 0, 2) as $spec)
                                            <span
                                                class="px-2 py-1 rounded-md bg-white/10 text-xs backdrop-blur-md text-white">{{ $spec }}</span>
                                        @endforeach
                                    @else
                                        <span class="px-2 py-1 rounded-md bg-white/10 text-xs backdrop-blur-md text-white">General
                                            Care</span>
                                    @endif
                                </div>
                                <p class="text-sm text-slate-200 line-clamp-2">
                                    {{ Str::limit($profile->written_bio ?? 'Experienced healthcare professional dedicated to providing quality care.', 100) }}
                                </p>

                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="p-4 grid grid-cols-2 gap-3 border-t border-white/5 rounded-b-2xl">
                            <a href="{{ route('messages.show', $nurse->id) }}"
                                class="flex items-center justify-center gap-2 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-semibold transition-colors text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                    </path>
                                </svg>
                                Message
                            </a>
                            <a href="{{ route('nurse.profile.show', $profile->id) }}"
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
                    <p>No nurses found matching your criteria.</p>
                </div>
            @endforelse
        </div>

    </div>
</x-patient-layout>

@push('scripts')
@endpush