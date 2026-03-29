<x-nurse-layout>
    @push('styles')
        <style>
            @keyframes gradient-shift {
                0%, 100% {
                    background-position: 0% 50%;
                }
                50% {
                    background-position: 100% 50%;
                }
            }

            @keyframes float {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-10px);
                }
            }

            body {
                background: linear-gradient(-45deg, #1e1b4b, #312e81, #4c1d95, #581c87, #0f172a);
                background-size: 400% 400%;
                animation: gradient-shift 15s ease infinite;
            }

            .glass-card {
                background: rgba(30, 27, 75, 0.7);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(139, 92, 246, 0.2);
                box-shadow: 0 8px 32px 0 rgba(139, 92, 246, 0.15);
                transition: all 0.3s ease;
            }

            .glass-card:hover {
                border-color: rgba(139, 92, 246, 0.4);
                transform: translateY(-2px);
                box-shadow: 0 12px 40px 0 rgba(139, 92, 246, 0.25);
            }

            .section-purple {
                background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(168, 85, 247, 0.05) 100%);
                border-left: 4px solid #8b5cf6;
            }

            .section-teal {
                background: linear-gradient(135deg, rgba(20, 184, 166, 0.1) 0%, rgba(45, 212, 191, 0.05) 100%);
                border-left: 4px solid #14b8a6;
            }

            .section-amber {
                background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(251, 191, 36, 0.05) 100%);
                border-left: 4px solid #f59e0b;
            }

            .section-rose {
                background: linear-gradient(135deg, rgba(244, 63, 94, 0.1) 0%, rgba(251, 113, 133, 0.05) 100%);
                border-left: 4px solid #f43f5e;
            }

            .floating-icon {
                animation: float 3s ease-in-out infinite;
            }
        </style>
    @endpush

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Header with Back Button -->
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <a href="{{ route('nurse.profile.my') }}"
                        class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Profile
                    </a>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-400 via-pink-400 to-teal-400 bg-clip-text text-transparent">
                        Edit Your Profile
                    </h1>
                    <p class="text-slate-400 mt-2">Update your information to attract the right patients</p>
                </div>
                <div class="floating-icon">
                    <svg class="w-16 h-16 text-purple-500/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-200 flex items-center gap-3 animate-pulse">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-200">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="font-semibold">Please fix the following errors:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-300 ml-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('nurse.profile.update', $nurseProfile->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- 1. Personal Information -->
                <div class="glass-card rounded-2xl p-8 section-purple">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-3 bg-purple-500/20 rounded-xl">
                            <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Personal Information</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-slate-300 text-sm font-bold mb-2">Profile Headline</label>
                            <input type="text" name="profile_headline"
                                class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none placeholder-slate-500 transition"
                                placeholder="e.g. Experienced Elderly Care Specialist"
                                value="{{ old('profile_headline', $nurseProfile->profile_headline) }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-slate-300 text-sm font-bold mb-2">About Me</label>
                            <textarea name="written_bio" rows="5"
                                class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none placeholder-slate-500 transition"
                                placeholder="Tell patients about your experience, approach to care, and what makes you special...">{{ old('written_bio', $nurseProfile->written_bio) }}</textarea>
                            <p class="text-xs text-slate-500 mt-2">This will be the first thing patients see - make it count!</p>
                        </div>
                    </div>
                </div>

                <!-- 2. Professional Details -->
                <div class="glass-card rounded-2xl p-8 section-teal">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-3 bg-teal-500/20 rounded-xl">
                            <svg class="w-6 h-6 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Professional Details</h3>
                    </div>

                    @php
                        $currentSpecializations = $nurseProfile->specializations ?? [];
                        $currentSkills = $nurseProfile->skills_checklist ?? [];
                    @endphp

                    <div class="mb-6">
                        <label class="block text-slate-300 text-sm font-bold mb-3">Specializations</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach(['Elderly Care', 'Post-Surgery', 'Pediatrics', 'Critical Care', 'Disability Support', 'Dementia Care', 'Palliative Care', 'Mental Health'] as $spec)
                                <label class="flex items-center space-x-2 text-slate-300 p-3 rounded-lg bg-slate-800/30 hover:bg-slate-800/50 transition cursor-pointer">
                                    <input type="checkbox" name="specializations[]" value="{{ $spec }}"
                                        {{ in_array($spec, $currentSpecializations) ? 'checked' : '' }}
                                        class="rounded border-slate-600 bg-slate-700 text-teal-500 focus:ring-teal-500">
                                    <span class="text-sm">{{ $spec }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-slate-300 text-sm font-bold mb-3">Skills</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach(['Wound Care', 'IV Therapy', 'Medication Administration', 'Diabetes Management', 'Catheter Care', 'Vital Signs Monitoring'] as $skill)
                                <label class="flex items-center space-x-2 text-slate-300 p-3 rounded-lg bg-slate-800/30 hover:bg-slate-800/50 transition cursor-pointer">
                                    <input type="checkbox" name="skills_checklist[]" value="{{ $skill }}"
                                        {{ in_array($skill, $currentSkills) ? 'checked' : '' }}
                                        class="rounded border-slate-600 bg-slate-700 text-teal-500 focus:ring-teal-500">
                                    <span class="text-sm">{{ $skill }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 3. Rates -->
                <div class="glass-card rounded-2xl p-8 section-amber">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-3 bg-amber-500/20 rounded-xl">
                            <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Your Rates</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-slate-300 text-sm font-bold mb-2">Hourly Rate (Min) ₹</label>
                            <input type="number" step="0.01" name="base_rate_hourly_min"
                                class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition"
                                value="{{ old('base_rate_hourly_min', $nurseProfile->base_rate_hourly_min) }}">
                        </div>
                        <div>
                            <label class="block text-slate-300 text-sm font-bold mb-2">Hourly Rate (Max) ₹</label>
                            <input type="number" step="0.01" name="base_rate_hourly_max"
                                class="w-full bg-slate-800/50 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition"
                                value="{{ old('base_rate_hourly_max', $nurseProfile->base_rate_hourly_max) }}">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 items-center justify-between pt-6">
                    <button type="button" onclick="document.getElementById('deleteModal').classList.remove('hidden')"
                        class="px-6 py-3 bg-red-500/10 hover:bg-red-500/20 border border-red-500/30 text-red-400 rounded-lg font-semibold transition transform hover:scale-105 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete Profile
                    </button>

                    <div class="flex gap-4">
                        <a href="{{ route('nurse.profile.my') }}"
                            class="px-8 py-3 bg-slate-700 hover:bg-slate-600 rounded-lg text-white font-semibold transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-purple-500 via-pink-500 to-teal-500 hover:from-purple-400 hover:via-pink-400 hover:to-teal-400 rounded-lg text-white font-bold shadow-lg shadow-purple-500/30 transition transform hover:scale-105 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="glass-card rounded-2xl p-8 max-w-md w-full animate-pulse">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 bg-red-500/20 rounded-xl">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white">Delete Profile?</h3>
            </div>
            <p class="text-slate-300 mb-6">
                Are you sure you want to delete your profile? This will remove all your profile information, but your account will remain active. You can create a new profile anytime.
            </p>
            <div class="flex gap-4">
                <button type="button" onclick="document.getElementById('deleteModal').classList.add('hidden')"
                    class="flex-1 px-6 py-3 bg-slate-700 hover:bg-slate-600 rounded-lg text-white font-semibold transition">
                    Cancel
                </button>
                <form method="POST" action="{{ route('nurse.profile.destroy', $nurseProfile->id) }}" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-6 py-3 bg-red-500 hover:bg-red-600 rounded-lg text-white font-bold transition">
                        Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-nurse-layout>
