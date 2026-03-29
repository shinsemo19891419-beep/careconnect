<x-patient-layout>
    <div class="py-12 px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white">Review Care Agreement</h1>
                    <p class="text-slate-400 mt-1">Review terms and sign the contract for assignment
                        #{{ $contract->assignment->id }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span
                        class="px-3 py-1 bg-yellow-500/20 text-yellow-500 rounded-full text-sm font-bold border border-yellow-500/20">
                        {{ ucfirst($contract->status) }}
                    </span>
                    <a href="{{ route('patient.dashboard') }}"
                        class="text-slate-400 hover:text-white transition-colors">
                        Back to Dashboard
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div
                    class="bg-green-500/10 text-green-400 p-4 rounded-xl border border-green-500/20 mb-8 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Contract Details Card -->
            <div class="bg-slate-800 rounded-2xl p-8 border border-white/10 shadow-xl mb-8 relative overflow-hidden">
                <!-- Status Watermark if Signed -->
                @if($contract->status === 'signed')
                    <div class="absolute top-10 right-10 transform rotate-12 pointer-events-none opacity-20">
                        <span
                            class="text-9xl font-bold text-green-500 border-8 border-green-500 rounded-xl px-4 py-2 uppercase">SIGNED</span>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 border-b border-white/5 pb-8">
                    <div>
                        <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-4">Parties</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-slate-500">Service Provider (Nurse)</p>
                                <p class="text-white font-semibold flex items-center gap-2">
                                    {{ $contract->assignment->nurseProfile->full_name }}
                                    @if($contract->nurse_signature_date)
                                        <i class="fas fa-check-circle text-green-500 text-xs" title="Verified"></i>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Recipient (Patient)</p>
                                <p class="text-white font-semibold flex items-center gap-2">
                                    {{ $contract->assignment->patientProfile->user->name }}
                                    @if($contract->patient_signature_date)
                                        <i class="fas fa-signature text-green-500 text-xs" title="Signed"></i>
                                    @endif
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
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-4">Special Terms &
                        Conditions</h3>
                    <div
                        class="bg-slate-900 border border-slate-700 rounded-xl p-6 text-slate-300 text-sm leading-relaxed whitespace-pre-wrap">
                        {{ $contract->special_terms ?: 'No special clauses added by the nurse.' }}
                    </div>
                </div>

                @if($contract->status !== 'signed')
                    <div class="border-t border-white/10 pt-8 mt-8">
                        <div class="flex items-start gap-3 mb-6">
                            <input type="checkbox" id="accept_terms"
                                class="mt-1 rounded bg-slate-900 border-slate-600 text-purple-600 focus:ring-purple-500"
                                required form="signForm">
                            <label for="accept_terms" class="text-sm text-slate-300">
                                I have read and agree to the terms listed above. I understand that by clicking "Sign
                                Contract", I am entering into a binding agreement with the service provider.
                            </label>
                        </div>

                        <div class="flex justify-end gap-4">
                            <form action="{{ route('patient.contracts.sign', $contract->id) }}" method="POST" id="signForm">
                                @csrf
                                <button type="submit"
                                    class="px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold rounded-xl shadow-lg hover:shadow-green-500/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                                    <i class="fas fa-file-signature"></i> Sign Contract
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="border-t border-white/10 pt-8 mt-8 flex justify-center">
                        <a href="{{ route('assignments.contract', $contract->assignment->id) }}" target="_blank"
                            class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl border border-white/20 transition-all flex items-center gap-2">
                            <i class="fas fa-download"></i> Download Signed PDF
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-patient-layout>