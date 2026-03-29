<x-nurse-layout>

    @push('styles')
        <style>
            .glass-card {
                background: rgba(30, 41, 59, 0.7);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.05);
            }

            .profile-header {
                background: radial-gradient(circle at top right, rgba(14, 165, 233, 0.2), transparent 40%),
                    radial-gradient(circle at bottom left, rgba(217, 70, 239, 0.1), transparent 40%);
            }

            .label-text {
                color: #94a3b8;
                font-size: 0.875rem;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .value-text {
                color: #f1f5f9;
                font-size: 1.125rem;
                font-weight: 600;
            }

            .badge {
                padding: 0.25rem 0.75rem;
                border-radius: 9999px;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
            }

            .badge-primary {
                background-color: rgba(14, 165, 233, 0.2);
                color: #38bdf8;
                border: 1px solid rgba(14, 165, 233, 0.3);
            }

            .badge-urgent {
                background-color: rgba(239, 68, 68, 0.2);
                color: #f87171;
                border: 1px solid rgba(239, 68, 68, 0.3);
            }
        </style>
    @endpush


    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Header / Status -->
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-white">Patient Profile</h1>
                    <p class="text-slate-400">View patient details and care requirements</p>
                </div>
                <!-- Actions -->
                <div class="flex gap-3">
                    @if(isset($currentAssignment) && $currentAssignment->status === 'active')
                        <!-- Contract Actions -->

                        <div
                            class="flex items-center gap-2 px-4 py-2 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-semibold rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            Active
                        </div>

                        <!-- Service Agreement Button -->
                        <form action="{{ route('agreements.create', $currentAssignment->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="flex items-center gap-2 px-4 py-2 bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-400 border border-indigo-500/20 font-semibold rounded-lg transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Service Agreement
                            </button>
                        </form>
                        <form action="{{ route('assignments.update', $currentAssignment->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to end this assignment?');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit"
                                class="px-4 py-2 bg-red-500/10 hover:bg-red-500/20 text-red-500 border border-red-500/20 font-semibold rounded-lg transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                End
                            </button>
                        </form>
                    @elseif(isset($currentAssignment) && $currentAssignment->status === 'pending')
                        <div
                            class="flex items-center gap-2 px-4 py-2 bg-amber-500/10 text-amber-400 border border-amber-500/20 font-semibold rounded-lg cursor-default">
                            <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Interest Sent — Awaiting Response
                        </div>
                    @else
                        <form action="{{ route('nurse.send-interest') }}" method="POST">
                            @csrf
                            <input type="hidden" name="patient_profile_id" value="{{ $patientProfile->id }}">
                            <button type="submit"
                                class="px-6 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-semibold rounded-lg transition-all flex items-center gap-2 shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 transform hover:scale-[1.02]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                    </path>
                                </svg>
                                Send Interest
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Left Column: Identity & Summary -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- ID Card -->
                    <div class="glass-card rounded-2xl p-6 profile-header text-center relative overflow-hidden">
                        <div
                            class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-primary-400 to-secondary-500 p-1 mb-4">
                            <div
                                class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center text-3xl font-bold text-white">
                                {{ substr($patientProfile->patient_full_name, 0, 1) }}
                            </div>
                        </div>
                        <h2 class="text-2xl font-bold text-white">{{ $patientProfile->patient_full_name }}</h2>
                        <p class="text-primary-400 font-medium">{{ $patientProfile->primary_need_category }}</p>

                        <div class="mt-6 flex justify-center gap-2">
                            <span class="badge badge-primary">{{ $patientProfile->gender }}</span>
                            <span
                                class="badge {{ $patientProfile->urgency_level === 'immediate' ? 'badge-urgent' : 'badge-primary' }}">
                                {{ $patientProfile->urgency_level }}
                            </span>
                        </div>

                        <div class="mt-6 border-t border-slate-700/50 pt-4 grid grid-cols-2 gap-4 text-left">
                            <div>
                                <p class="label-text">Age</p>
                                <p class="value-text">{{ \Carbon\Carbon::parse($patientProfile->date_of_birth)->age }}
                                    Years
                                </p>
                            </div>
                            <div>
                                <p class="label-text">Language</p>
                                <p class="value-text">{{ $patientProfile->primary_language }}</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-700/50 text-left">
                            <p class="label-text">Joined</p>
                            <p class="text-slate-300 text-sm">
                                {{ $patientProfile->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-700/50 text-left">
                            <p class="label-text">Last Updated</p>
                            <p class="text-slate-300 text-sm">
                                {{ $patientProfile->updated_at->format('M d, Y h:i A') }}
                            </p>
                        </div>
                    </div>

                    <!-- Quick Contacts -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-700/50 pb-2">Primary
                            Physician
                        </h3>
                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-slate-800 rounded-lg">
                                <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-200">
                                    {{ $patientProfile->primary_physician_name ?? 'Not Listed' }}
                                </p>
                                <p class="text-sm text-slate-400">
                                    {{ $patientProfile->primary_physician_contact ?? 'No Contact' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Detailed Info -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Medical Overview -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                </path>
                            </svg>
                            <h3 class="text-xl font-bold text-white">Medical Overview</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <p class="label-text mb-2">Current Medications</p>
                                <div
                                    class="bg-slate-800/50 p-3 rounded-lg text-slate-300 text-sm leading-relaxed border border-slate-700">
                                    {{ $patientProfile->current_medications ?? 'None listed' }}
                                </div>
                            </div>
                            <div>
                                <p class="label-text mb-2">Allergies</p>
                                <div
                                    class="bg-red-900/10 p-3 rounded-lg text-red-300 text-sm leading-relaxed border border-red-900/20">
                                    {{ $patientProfile->allergies ?? 'None listed' }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <p class="label-text mb-2">Description & Notes</p>
                            <p class="text-slate-300 leading-relaxed">
                                {{ $patientProfile->description ?? 'No additional notes provided.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Care Logistics -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <h3 class="text-xl font-bold text-white">Care Logistics & Preferences</h3>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div>
                                <p class="label-text">Service Type</p>
                                <p class="value-text capitalize">
                                    {{ str_replace('_', ' ', $patientProfile->service_type) }}
                                </p>
                            </div>
                            <div>
                                <p class="label-text">Mobility</p>
                                <p class="value-text capitalize">
                                    {{ str_replace('_', ' ', $patientProfile->mobility_level) }}
                                </p>
                            </div>
                            <div>
                                <p class="label-text">Start Date</p>
                                <p class="value-text">
                                    {{ $patientProfile->planned_start_date ? \Carbon\Carbon::parse($patientProfile->planned_start_date)->format('M d, Y') : 'TBD' }}
                                </p>
                            </div>
                            <div>
                                <p class="label-text">Location</p>
                                <p class="value-text">{{ $patientProfile->city }}, {{ $patientProfile->state }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-6 pt-6 border-t border-slate-700/50">
                            <div>
                                <p class="label-text">Residence</p>
                                <p class="value-text">{{ $patientProfile->residence_type ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="label-text">Budget Range</p>
                                <p class="value-text">
                                    @if($patientProfile->budget_min_rate && $patientProfile->budget_max_rate)
                                        ${{ $patientProfile->budget_min_rate }} - ${{ $patientProfile->budget_max_rate }} /
                                        {{ $patientProfile->budget_rate_period }}
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="label-text">Nurse Gender</p>
                                <p class="value-text capitalize">
                                    {{ str_replace('_', ' ', $patientProfile->nurse_gender_preference ?? 'Any') }}
                                </p>
                            </div>
                            <div>
                                <p class="label-text">Driving License</p>
                                <p class="value-text capitalize">
                                    {{ str_replace('_', ' ', $patientProfile->nurse_driver_license_pref ?? 'N/A') }}
                                </p>
                            </div>
                        </div>

                        @if($patientProfile->shift_preferences)
                            <div class="mt-6">
                                <p class="label-text mb-2">Shift Preferences</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($patientProfile->shift_preferences as $shift)
                                        <span
                                            class="px-3 py-1 bg-slate-800 rounded-lg text-slate-300 text-sm border border-slate-700 capitalize">
                                            {{ $shift }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mt-6 pt-6 border-t border-slate-700/50 flex flex-wrap gap-3">
                            @if($patientProfile->needs_translator)
                                <span class="badge badge-primary">Translator Needed</span>
                            @endif
                            @if($patientProfile->needs_sign_language)
                                <span class="badge badge-primary">Sign Language</span>
                            @endif
                            @if($patientProfile->elevator_access)
                                <span class="badge badge-primary">Elevator Access</span>
                            @endif
                            @if($patientProfile->parking_available)
                                <span class="badge badge-primary">Parking Available</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-nurse-layout>