<x-nurse-layout>
    <div class="py-12 px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white">Draft Contract</h1>
                    <p class="text-slate-400 mt-1">Edit terms for assignment #{{ $contract->assignment->id }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span
                        class="px-3 py-1 bg-yellow-500/20 text-yellow-500 rounded-full text-sm font-bold border border-yellow-500/20">
                        {{ ucfirst($contract->status) }}
                    </span>
                    <a href="{{ route('nurse.patient.show', $contract->assignment->patient_profile_id) }}"
                        class="text-slate-400 hover:text-white transition-colors">
                        Cancel
                    </a>
                </div>
            </div>

            <!-- Contract Details Card -->
            <div class="bg-slate-800 rounded-2xl p-8 border border-white/10 shadow-xl mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 border-b border-white/5 pb-8">
                    <div>
                        <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-4">Parties</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-slate-500">Nurse (Provider)</p>
                                <p class="text-white font-semibold">{{ $contract->assignment->nurseProfile->full_name }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Patient (Recipient)</p>
                                <p class="text-white font-semibold">
                                    {{ $contract->assignment->patientProfile->user->name }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-4">Assignment Terms</h3>
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-slate-500">Start Date</p>
                                    <p class="text-white font-semibold">
                                        {{ $contract->assignment->start_date->format('M d, Y') }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">End Date</p>
                                    <p class="text-white font-semibold">
                                        {{ $contract->assignment->end_date ? $contract->assignment->end_date->format('M d, Y') : 'Ongoing' }}
                                    </p>
                                </div>
                            </div>
                            <!-- Placeholder for Rate if we had fixed rate in assignment -->
                        </div>
                    </div>
                </div>

                <form action="{{ route('nurse.contracts.update', $contract->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-8">
                        <label for="special_terms" class="block text-white font-bold mb-2">Special Terms &
                            Conditions</label>
                        <p class="text-slate-400 text-sm mb-4">Add any specific clauses, travel fees, or agreements
                            discussed with the patient. These becomes legally binding once signed.</p>

                        <textarea name="special_terms" id="special_terms" rows="10"
                            class="w-full bg-slate-900 border border-slate-700 rounded-xl p-4 text-white focus:outline-none focus:border-purple-500 transition-colors placeholder-slate-600"
                            placeholder="e.g. 1. Patient agrees to cover travel expenses up to ₹500/day.&#10;2. Nurse will provide own meals.&#10;3. Payment due weekly on Fridays.">{{ old('special_terms', $contract->special_terms) }}</textarea>
                        @error('special_terms')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-4">
                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-lg hover:shadow-purple-500/25 transition-all transform hover:-translate-y-0.5">
                            Save Terms & Update Draft
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-nurse-layout>