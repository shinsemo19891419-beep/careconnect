<x-patient-layout>
    <div class="py-12 px-6">
        <!-- Header -->
        <header class="flex justify-between items-center mb-10 max-w-7xl mx-auto">
            <div>
                <h1 class="text-3xl font-bold text-white">Nurse Profile</h1>
                <p class="text-slate-400 mt-1">View professional nursing profile details</p>
            </div>
            <a href="{{ route('patient.dashboard') }}"
                class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white font-semibold rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Back to Dashboard
            </a>
        </header>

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
                                    {{ substr($nurseProfile->full_name ?? 'N', 0, 1) }}
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-1">{{ $nurseProfile->full_name ?? 'Nurse' }}</h3>
                            <p class="text-purple-300 text-sm mb-4">
                                {{ $nurseProfile->profile_headline ?? 'Professional Nurse' }}
                            </p>

                            <div class="flex justify-center gap-2 mb-4">
                                @if($nurseProfile->is_verified)
                                    <span class="px-2 py-1 bg-green-500/20 text-green-300 rounded-full text-xs font-bold">✓
                                        Verified</span>
                                @endif
                                @if($nurseProfile->is_active)
                                    <span
                                        class="px-2 py-1 bg-purple-500/20 text-purple-300 rounded-full text-xs font-bold">Active</span>
                                @endif
                            </div>

                            <div class="border-t border-white/10 pt-4 grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-slate-400">Rating</p>
                                    <p class="text-white font-bold">⭐
                                        {{ number_format($averageRating ?? 0, 1) }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-slate-400">Experience</p>
                                    @php
                                        $totalYears = 0;
                                        foreach (($nurseProfile->work_history ?? []) as $work) {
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
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="text-slate-300">{{ $nurseProfile->city ?? 'City' }},
                                        {{ $nurseProfile->state ?? 'State' }}</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-6 space-y-3">
                                @auth
                                    @if(auth()->user()->isPatient())
                                        @if($currentAssignment)
                                            @if($currentAssignment->status === 'pending')
                                                <button disabled
                                                    class="block w-full py-2 bg-yellow-500/20 text-yellow-500 font-semibold rounded-lg text-sm transition-all text-center cursor-not-allowed border border-yellow-500/20">
                                                    <i class="fas fa-clock mr-2"></i> Request Pending
                                                </button>
                                            @elseif($currentAssignment->status === 'active')
                                                <div class="space-y-2">
                                                    <button disabled
                                                        class="block w-full py-2 bg-green-500/20 text-green-500 font-semibold rounded-lg text-sm transition-all text-center cursor-not-allowed border border-green-500/20">
                                                        <i class="fas fa-check-circle mr-2"></i> Active Assignment
                                                    </button>

                                                    <a href="{{ route('assignments.contract', $currentAssignment->id) }}"
                                                        class="block w-full py-2 bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-400 font-semibold rounded-lg text-sm transition-all text-center border border-indigo-500/20">
                                                        <i class="fas fa-file-signature mr-2"></i> View Care Agreement
                                                    </a>



                                                    <button onclick="document.getElementById('reviewModal').classList.remove('hidden')"
                                                        class="block w-full py-2 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white font-semibold rounded-lg text-sm transition-all text-center shadow-lg hover:shadow-yellow-500/25">
                                                        <i class="fas fa-star mr-2"></i> Leave a Review
                                                    </button>

                                                    <form action="{{ route('assignments.update', $currentAssignment->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Are you sure you want to end this assignment?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button type="submit"
                                                            class="block w-full py-2 bg-red-500/10 hover:bg-red-500/20 text-red-500 border border-red-500/20 font-semibold rounded-lg text-sm transition-all text-center">
                                                            <i class="fas fa-ban mr-2"></i> End Assignment
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        @else
                                            <form action="{{ route('assignments.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="nurse_profile_id" value="{{ $nurseProfile->id }}">
                                                <button type="submit"
                                                    class="block w-full py-2 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold rounded-lg text-sm transition-all text-center shadow-lg hover:shadow-blue-500/25">
                                                    Request Service
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                @endauth

                                <a href="{{ route('messages.show', $nurseProfile->user_id) }}"
                                    class="block w-full py-2 bg-white/5 hover:bg-white/10 text-white font-semibold rounded-lg text-sm transition-all text-center border border-white/10">
                                    Message Nurse
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Profile Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- About -->
                    @if($nurseProfile->written_bio)
                        <div
                            class="relative overflow-hidden rounded-2xl p-6 bg-slate-800/50 backdrop-blur-md border border-white/10">
                            <h4 class="text-purple-400 font-semibold mb-2">About Me</h4>
                            <p class="text-slate-300 text-sm leading-relaxed">{{ $nurseProfile->written_bio }}</p>
                        </div>
                    @endif

                    <!-- Professional Info -->
                    <div
                        class="relative overflow-hidden rounded-2xl p-6 bg-slate-800/50 backdrop-blur-md border border-white/10">
                        <h4 class="text-purple-400 font-semibold mb-3">Professional Background</h4>

                        @if($nurseProfile->specializations && count($nurseProfile->specializations) > 0)
                            <div class="mb-3">
                                <p class="text-slate-400 text-xs mb-2">Specializations</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($nurseProfile->specializations as $spec)
                                        <span
                                            class="px-2 py-1 bg-purple-500/20 text-purple-300 rounded text-xs">{{ $spec }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($nurseProfile->credentials_licenses && count($nurseProfile->credentials_licenses) > 0)
                            <div class="mb-3">
                                <p class="text-slate-400 text-xs mb-2">Credentials</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($nurseProfile->credentials_licenses as $cred)
                                        <span
                                            class="px-2 py-1 bg-emerald-500/20 text-emerald-300 rounded text-xs">{{ $cred }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($nurseProfile->languages && count($nurseProfile->languages) > 0)
                            <div>
                                <p class="text-slate-400 text-xs mb-2">Languages</p>
                                <p class="text-slate-300 text-sm">{{ implode(', ', $nurseProfile->languages) }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Rates -->
                    <div
                        class="relative overflow-hidden rounded-2xl p-6 bg-slate-800/50 backdrop-blur-md border border-white/10">
                        <h4 class="text-purple-400 font-semibold mb-3">Rates</h4>
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            @if($nurseProfile->base_rate_hourly_min && $nurseProfile->base_rate_hourly_max)
                                <div>
                                    <p class="text-slate-400 text-xs">Hourly</p>
                                    <p class="text-white font-semibold">₹{{ $nurseProfile->base_rate_hourly_min }} -
                                        ₹{{ $nurseProfile->base_rate_hourly_max }}</p>
                                </div>
                            @endif
                            @if($nurseProfile->base_rate_daily_min && $nurseProfile->base_rate_daily_max)
                                <div>
                                    <p class="text-slate-400 text-xs">Daily</p>
                                    <p class="text-white font-semibold">₹{{ $nurseProfile->base_rate_daily_min }} -
                                        ₹{{ $nurseProfile->base_rate_daily_max }}</p>
                                </div>
                            @endif
                            @if($nurseProfile->base_rate_live_in_min && $nurseProfile->base_rate_live_in_max)
                                <div>
                                    <p class="text-slate-400 text-xs">Live-in</p>
                                    <p class="text-white font-semibold">₹{{ $nurseProfile->base_rate_live_in_min }} -
                                        ₹{{ $nurseProfile->base_rate_live_in_max }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Reviews Section -->
                    <div
                        class="relative overflow-hidden rounded-2xl p-6 bg-slate-800/50 backdrop-blur-md border border-white/10">
                        <h4 class="text-purple-400 font-semibold mb-4 flex items-center gap-2">
                            Patient Reviews
                            <span
                                class="text-xs bg-slate-700 text-slate-300 px-2 py-0.5 rounded-full">{{ $reviews->count() }}</span>
                        </h4>

                        <div class="space-y-4">
                            @forelse($reviews as $review)
                                <div class="bg-slate-900/50 p-4 rounded-xl border border-white/5">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-300">
                                                {{ substr($review->patientProfile->user->name ?? 'P', 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-white">
                                                    {{ $review->patientProfile->user->name ?? 'Patient' }}
                                                </p>
                                                <p class="text-xs text-slate-500">{{ $review->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex text-yellow-500 text-xs">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-slate-700' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-slate-300 text-sm italic">"{{ $review->feedback }}"</p>
                                    <div class="mt-2 flex items-center gap-1 text-xs text-green-400/80">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Verified Assignment</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-slate-500">
                                    <p>No reviews yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal -->
    @if(auth()->check() && auth()->user()->isPatient() && $currentAssignment && $currentAssignment->status === 'active')
        <div id="reviewModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
            aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-slate-900/90 transition-opacity" aria-hidden="true"
                    onclick="document.getElementById('reviewModal').classList.add('hidden')"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div
                    class="inline-block align-bottom bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-700">
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="nurse_profile_id" value="{{ $nurseProfile->id }}">
                        <input type="hidden" name="assignment_id" value="{{ $currentAssignment->id }}">

                        <div class="bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-white mb-4" id="modal-title">Write a Review</h3>

                            <div class="mb-4">
                                <label class="block text-slate-400 text-sm font-bold mb-2">Rating</label>
                                <div class="rating-group">
                                    <!-- Star 5 -->
                                    <input type="radio" id="start5" name="rating" value="5" class="hidden" />
                                    <label for="start5" class="star" title="5 Stars">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                    </label>

                                    <!-- Star 4 -->
                                    <input type="radio" id="start4" name="rating" value="4" class="hidden" />
                                    <label for="start4" class="star" title="4 Stars">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                    </label>

                                    <!-- Star 3 -->
                                    <input type="radio" id="start3" name="rating" value="3" class="hidden" />
                                    <label for="start3" class="star" title="3 Stars">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                    </label>

                                    <!-- Star 2 -->
                                    <input type="radio" id="start2" name="rating" value="2" class="hidden" />
                                    <label for="start2" class="star" title="2 Stars">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                    </label>

                                    <!-- Star 1 -->
                                    <input type="radio" id="start1" name="rating" value="1" class="hidden" />
                                    <label for="start1" class="star" title="1 Star">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                    </label>
                                </div>
                                @error('rating')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <style>
                                    .rating-group {
                                        display: inline-flex;
                                        flex-direction: row-reverse;
                                        gap: 0.25rem;
                                    }

                                    .rating-group .star {
                                        color: #cbd5e1;
                                        /* slate-300 */
                                        cursor: pointer;
                                        transition: color 0.2s;
                                        width: 2rem;
                                        height: 2rem;
                                    }

                                    .rating-group .star:hover,
                                    .rating-group .star:hover~.star {
                                        color: #fbbf24;
                                        /* amber-400 */
                                    }

                                    .rating-group input:checked~.star {
                                        color: #fbbf24;
                                        /* amber-400 */
                                    }

                                    .rating-group input:focus~.star {
                                        /* Optional focus state */
                                    }
                                </style>
                            </div>

                            <div class="mb-4">
                                <label class="block text-slate-400 text-sm font-bold mb-2">Feedback</label>
                                <textarea name="feedback" rows="4"
                                    class="w-full bg-slate-900/50 border border-slate-700 rounded-lg p-3 text-white focus:outline-none focus:border-purple-500"
                                    placeholder="Share your experience..." required></textarea>
                                <p class="text-xs text-slate-500 mt-1"><i class="fas fa-lock mr-1"></i> Verified Review
                                    (Immutable)</p>
                            </div>
                        </div>
                        <div class="bg-slate-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-slate-700">
                            <button type="submit"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-purple-600 text-base font-medium text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Submit Review
                            </button>
                            <button type="button"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-slate-600 shadow-sm px-4 py-2 bg-slate-700 text-base font-medium text-slate-300 hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                                onclick="document.getElementById('reviewModal').classList.add('hidden')">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
    </div>
    </div>
    </div>
</x-patient-layout>