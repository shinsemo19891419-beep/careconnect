<x-app-layout>
    <div class="py-12 px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white">Care Agreement Workspace</h1>
                    <p class="text-slate-400 mt-1">Assignment #{{ $contract->assignment->id }}</p>
                </div>
                <div class="flex items-center gap-3">
                    @if($contract->status === 'signed')
                        <span class="px-4 py-2 bg-green-500/20 text-green-500 rounded-full font-bold border border-green-500/20">
                            Finalized & Signed
                        </span>
                    @else
                        <span class="px-4 py-2 bg-yellow-500/20 text-yellow-500 rounded-full font-bold border border-yellow-500/20">
                            Draft / In Review
                        </span>
                    @endif
                    <a href="{{ Auth::user()->isNurse() ? route('nurse.patient.show', $contract->assignment->patient_profile_id) : route('patient.dashboard') }}"
                        class="text-slate-400 hover:text-white transition-colors">
                        Back to Dashboard
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-500/10 text-green-400 p-4 rounded-xl border border-green-500/20 mb-8 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/10 text-red-400 p-4 rounded-xl border border-red-500/20 mb-8 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Main Content -->
            <div class="bg-slate-800 rounded-2xl p-8 border border-white/10 shadow-xl mb-8 relative overflow-hidden">
                <!-- Watermark -->
                @if($contract->status === 'signed')
                    <div class="absolute top-10 right-10 transform rotate-12 pointer-events-none opacity-20">
                        <span class="text-9xl font-bold text-green-500 border-8 border-green-500 rounded-xl px-4 py-2 uppercase">SIGNED</span>
                    </div>
                @endif

                <!-- Parties & Terms -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 border-b border-white/5 pb-8">
                    <div>
                        <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-4">Parties</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-slate-500">Service Provider (Nurse)</p>
                                <p class="text-white font-semibold flex items-center gap-2">
                                    {{ $contract->assignment->nurseProfile->full_name }}
                                    @if($contract->nurse_signature_date)
                                        <i class="fas fa-check-circle text-green-500 text-xs" title="Signed on {{ $contract->nurse_signature_date->format('M d, Y') }}"></i>
                                    @else
                                        <i class="fas fa-clock text-yellow-500 text-xs" title="Pending Signature"></i>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Recipient (Patient)</p>
                                <p class="text-white font-semibold flex items-center gap-2">
                                    {{ $contract->assignment->patientProfile->user->name }}
                                    @if($contract->patient_signature_date)
                                        <i class="fas fa-check-circle text-green-500 text-xs" title="Signed on {{ $contract->patient_signature_date->format('M d, Y') }}"></i>
                                    @else
                                        <i class="fas fa-clock text-yellow-500 text-xs" title="Pending Signature"></i>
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

                <!-- Shared Editing Section -->
                <div class="mb-8">
                    <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-4">Special Terms & Conditions</h3>
                    
                    @php
                        $userSigned = (Auth::user()->isNurse() && $contract->nurse_signature_date) || (Auth::user()->isPatient() && $contract->patient_signature_date);
                        $isFullySigned = $contract->status === 'signed';
                    @endphp

                    @if(!$isFullySigned)
                        @if($userSigned)
                            <div class="bg-slate-900/50 border border-slate-700/50 rounded-xl p-6 mb-4">
                                <p class="text-slate-300 text-sm leading-relaxed whitespace-pre-wrap">{{ $contract->special_terms ?: 'No special clauses added.' }}</p>
                            </div>
                            
                            <div class="flex items-center justify-between bg-blue-500/10 text-blue-400 p-4 rounded-xl border border-blue-500/20">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-check-circle text-xl"></i>
                                    <div>
                                        <p class="font-bold">You have signed this contract</p>
                                        <p class="text-xs opacity-80">Waiting for counter-party signature.</p>
                                    </div>
                                </div>
                                <button onclick="document.getElementById('editFormContainer').classList.remove('hidden'); this.parentElement.classList.add('hidden');" 
                                    class="text-xs border border-blue-400/30 px-3 py-1.5 rounded-lg hover:bg-blue-500/20 transition-all">
                                    Edit Terms (Voids Signature)
                                </button>
                            </div>

                            <div id="editFormContainer" class="hidden mt-4">
                        @else
                            <div id="editFormContainer">
                        @endif
                        
                                <form action="{{ route('contracts.update', $contract->id) }}" method="POST" id="termsForm">
                                    @csrf
                                    @method('PATCH')
                                    <div class="relative">
                                        <textarea name="special_terms" rows="6" 
                                            class="w-full bg-slate-900 border border-slate-700 rounded-xl p-4 text-slate-300 focus:border-purple-500 focus:ring-purple-500 mb-2 transition-all"
                                            placeholder="Add any special clauses, travel fees, or specific duties here..."
                                            oninput="document.getElementById('updateBtn').classList.remove('hidden');"
                                        >{{ old('special_terms', $contract->special_terms) }}</textarea>
                                        
                                        <p class="text-xs text-slate-500 mb-4">
                                            <i class="fas fa-info-circle"></i> 
                                            Editing terms will <strong>reset all signatures</strong>. Both parties must sign the latest version.
                                        </p>

                                        <button type="submit" id="updateBtn" class="absolute bottom-8 right-4 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold rounded-lg shadow-lg transition-all {{ $userSigned ? 'hidden' : '' }}">
                                            Update Terms & Reset Signatures
                                        </button>
                                    </div>
                                </form>
                            </div>
                    @else
                         <div class="bg-slate-900 border border-slate-700 rounded-xl p-6 text-slate-300 text-sm leading-relaxed whitespace-pre-wrap">
                            {{ $contract->special_terms ?: 'No special clauses added.' }}
                        </div>
                        <p class="text-xs text-slate-500 mt-2">Contract is finalized. Terms cannot be changed.</p>
                    @endif
                </div>

                <!-- Signature Section -->
                @if(!$isFullySigned && !$userSigned)
                    <div id="signSection" class="border-t border-white/10 pt-8 mt-8 transition-opacity duration-300">
                        <div class="flex items-start gap-3 mb-6">
                            <input type="checkbox" id="accept_terms"
                                class="mt-1 rounded bg-slate-900 border-slate-600 text-purple-600 focus:ring-purple-500"
                                required form="signForm">
                            <label for="accept_terms" class="text-sm text-slate-300">
                                I have read and agree to the terms listed above. I understand that by clicking "Sign Contract", I am entering into a binding agreement.
                            </label>
                        </div>

                        <div class="flex justify-end gap-4">
                            <form action="{{ route('contracts.sign', $contract->id) }}" method="POST" id="signForm">
                                @csrf
                                <button type="submit"
                                    class="px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold rounded-xl shadow-lg hover:shadow-green-500/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                                    <i class="fas fa-file-signature"></i> Sign Contract
                                </button>
                            </form>
                        </div>
                    </div>
                @elseif($isFullySigned)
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

    @push('scripts')
    <script>
        const textarea = document.querySelector('textarea[name="special_terms"]');
        const updateBtn = document.getElementById('updateBtn');
        
        if(textarea) {
            textarea.addEventListener('input', function() {
                updateBtn.classList.remove('hidden');
            });
        }
    </script>
    @endpush
</x-app-layout>