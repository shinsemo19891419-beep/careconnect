@php
    $layout = Auth::user()->isNurse() ? 'nurse-layout' : 'patient-layout';
@endphp

<x-dynamic-component :component="$layout">
    <div class="py-6">
        <div class="max-w-6xl mx-auto">

            {{-- ══════ Header ══════ --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <span class="text-xs font-mono text-indigo-400 bg-indigo-500/10 px-3 py-1 rounded-full border border-indigo-500/20">
                            {{ $contract->agreement_uid ?? 'DSA-DRAFT' }}
                        </span>
                        @php
                            $statusConfig = match($contract->status) {
                                'draft' => ['label' => 'Draft', 'color' => 'yellow'],
                                'nurse_signed' => ['label' => 'Nurse Signed — Awaiting Patient', 'color' => 'blue'],
                                'fully_signed' => ['label' => 'Fully Signed & Locked', 'color' => 'green'],
                                default => ['label' => ucfirst($contract->status), 'color' => 'slate'],
                            };
                        @endphp
                        <span class="px-3 py-1 bg-{{ $statusConfig['color'] }}-500/20 text-{{ $statusConfig['color'] }}-400 rounded-full text-xs font-bold border border-{{ $statusConfig['color'] }}-500/20">
                            {{ $statusConfig['label'] }}
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Dynamic Service Accord</h1>
                    @php
                        $otherPartyName = Auth::user()->isNurse() 
                            ? ($contract->assignment->patientProfile->patient_full_name ?? 'Patient')
                            : ($contract->assignment->nurseProfile->full_name ?? 'Nurse');
                    @endphp
                    <p class="text-slate-400 text-sm mt-1">Agreement with <span class="text-white font-semibold">{{ $otherPartyName }}</span></p>
                </div>
                <a href="{{ Auth::user()->isNurse() ? route('nurse.patient.show', $contract->assignment->patient_profile_id) : route('patient.dashboard') }}"
                   class="text-slate-400 hover:text-white transition-colors text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Dashboard
                </a>
            </div>

            {{-- Flash Messages --}}
            @foreach(['success' => 'green', 'error' => 'red', 'warning' => 'yellow'] as $type => $color)
                @if(session($type))
                    <div class="bg-{{ $color }}-500/10 text-{{ $color }}-400 p-4 rounded-xl border border-{{ $color }}-500/20 mb-6 flex items-center gap-3 animate-pulse-once">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            {{-- ══════ Edit Request Workflow ══════ --}}
            @if($contract->isEditRequested())
                @if($contract->edit_request_by === Auth::id())
                    <div class="bg-yellow-500/10 text-yellow-500 p-4 rounded-xl border border-yellow-500/20 mb-6 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <p class="font-bold text-sm">Edit Request Sent</p>
                                <p class="text-xs opacity-80">Waiting for the other party to approve. Signatures will be voided upon approval.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-indigo-500/10 text-indigo-400 p-6 rounded-xl border border-indigo-500/20 mb-6">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-indigo-500/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white">Edit Request Received</h3>
                                    <p class="text-sm text-indigo-200/70">The other party wants to make changes to this agreement.</p>
                                    <p class="text-xs text-indigo-200/50 mt-1">⚠ Approving this will <strong>void all current signatures</strong> and unlock the agreement.</p>
                                </div>
                            </div>
                            <div class="flex gap-3 w-full sm:w-auto">
                                <form action="{{ route('agreements.edit.reject', $contract->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-lg text-sm font-bold transition-colors">
                                        Reject
                                    </button>
                                </form>
                                <form action="{{ route('agreements.edit.approve', $contract->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-bold transition-colors shadow-lg shadow-indigo-500/20">
                                        Approve & Unlock
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            {{-- ══════ Parties Banner ══════ --}}
            <div class="bg-slate-800/60 backdrop-blur-xl rounded-2xl border border-white/5 p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Nurse --}}
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-cyan-500/20">
                            {{ strtoupper(substr($contract->assignment->nurseProfile->full_name ?? 'N', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Service Provider</p>
                            <p class="text-white font-semibold flex items-center gap-2">
                                {{ $contract->assignment->nurseProfile->full_name }}
                                @if($contract->nurse_signature_date)
                                    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                @else
                                    <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </p>
                        </div>
                    </div>
                    {{-- Divider --}}
                    <div class="hidden md:flex items-center justify-center">
                        <div class="flex items-center gap-3 text-slate-600">
                            <div class="h-px w-8 bg-slate-700"></div>
                            <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            <div class="h-px w-8 bg-slate-700"></div>
                        </div>
                    </div>
                    {{-- Patient --}}
                    <div class="flex items-center gap-4 md:justify-end">
                        <div class="md:order-2 w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-purple-500/20">
                            {{ strtoupper(substr($contract->assignment->patientProfile->user->name ?? 'P', 0, 1)) }}
                        </div>
                        <div class="md:text-right">
                            <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Client / Guardian</p>
                            <p class="text-white font-semibold flex items-center gap-2 md:justify-end">
                                {{ $contract->assignment->patientProfile->user->name }}
                                @if($contract->patient_signature_date)
                                    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                @else
                                    <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══════ Main Content: Split-Screen ══════ --}}
            <form action="{{ route('agreements.update', $contract->id) }}" method="POST" id="dsaForm">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- ──── LEFT: Standard Clauses (Read-Only) ──── --}}
                    <div class="bg-slate-800/50 backdrop-blur-xl rounded-2xl border border-white/5 overflow-hidden">
                        <div class="p-5 border-b border-white/5 bg-slate-800/80">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-500/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-white font-bold text-sm">Standard Clauses</h3>
                                    <p class="text-slate-500 text-xs">Pre-built legal protections</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 space-y-4 max-h-[600px] overflow-y-auto custom-scrollbar">
                            @foreach($contract->standard_clauses ?? \App\Models\Contract::getDefaultStandardClauses() as $i => $clause)
                                <div class="group"
                                     x-data="{ open: false }">
                                    <button type="button" @click="open = !open"
                                            class="w-full flex items-center justify-between p-3 rounded-xl bg-slate-900/50 border border-slate-700/50 hover:border-indigo-500/30 transition-all text-left">
                                        <div class="flex items-center gap-3">
                                            <span class="w-6 h-6 bg-indigo-500/20 text-indigo-400 rounded-md flex items-center justify-center text-xs font-bold">{{ $i + 1 }}</span>
                                            <span class="text-white text-sm font-medium">{{ $clause['title'] }}</span>
                                        </div>
                                        <svg class="w-4 h-4 text-slate-500 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-transition x-cloak class="mt-2 px-4 py-3 bg-slate-900/30 rounded-xl border border-slate-800">
                                        <p class="text-slate-400 text-xs leading-relaxed">{{ $clause['text'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ──── RIGHT: Negotiated Terms (Editable) ──── --}}
                    <div class="bg-slate-800/50 backdrop-blur-xl rounded-2xl border border-white/5 overflow-hidden">
                        <div class="p-5 border-b border-white/5 bg-slate-800/80">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-white font-bold text-sm">Negotiated Terms</h3>
                                    <p class="text-slate-500 text-xs">{{ $contract->isLocked() ? 'Read-only (finalized)' : 'Editable by both parties' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 space-y-6 max-h-[600px] overflow-y-auto custom-scrollbar">

                            {{-- Scope of Work Checklist --}}
                            <div>
                                <h4 class="text-slate-300 text-xs font-bold uppercase tracking-wider mb-3 flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 00-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 011 1v3a1 1 0 01-2 0V8a1 1 0 011-1z"/></svg>
                                    Scope of Work
                                </h4>
                                <div class="grid grid-cols-1 gap-2">
                                    @foreach($scopeItems as $key => $label)
                                        <label class="flex items-center gap-3 p-2.5 rounded-lg bg-slate-900/50 border border-slate-700/30 hover:border-emerald-500/30 transition-all cursor-pointer group {{ $contract->isLocked() ? 'pointer-events-none opacity-75' : '' }}">
                                            <input type="checkbox"
                                                   name="scope_of_work[]"
                                                   value="{{ $key }}"
                                                   {{ ($contract->scope_of_work[$key] ?? false) ? 'checked' : '' }}
                                                   {{ $contract->isLocked() ? 'disabled' : '' }}
                                                   class="rounded bg-slate-900 border-slate-600 text-emerald-500 focus:ring-emerald-500 focus:ring-offset-0">
                                            <span class="text-sm text-slate-300 group-hover:text-white transition-colors">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Rate & Schedule --}}
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Negotiated Rate</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm">$</span>
                                        <input type="number" name="negotiated_rate" step="0.01" min="0"
                                               value="{{ old('negotiated_rate', $contract->negotiated_rate) }}"
                                               {{ $contract->isLocked() ? 'disabled' : '' }}
                                               class="w-full bg-slate-900 border border-slate-700 rounded-xl pl-7 pr-3 py-2.5 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500 {{ $contract->isLocked() ? 'opacity-75' : '' }}">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Rate Period</label>
                                    <select name="rate_period"
                                            {{ $contract->isLocked() ? 'disabled' : '' }}
                                            class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2.5 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500 {{ $contract->isLocked() ? 'opacity-75' : '' }}">
                                        <option value="hourly" {{ $contract->rate_period === 'hourly' ? 'selected' : '' }}>Per Hour</option>
                                        <option value="daily" {{ $contract->rate_period === 'daily' ? 'selected' : '' }}>Per Day</option>
                                        <option value="live_in" {{ $contract->rate_period === 'live_in' ? 'selected' : '' }}>Live-In</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Shift Times --}}
                            <div>
                                <label class="block text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Shift Schedule</label>
                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <label class="text-xs text-slate-500 mb-1 block">Start Time</label>
                                        <input type="time" name="shift_start"
                                               value="{{ $contract->shift_schedule['start_time'] ?? '08:00' }}"
                                               {{ $contract->isLocked() ? 'disabled' : '' }}
                                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2.5 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500 {{ $contract->isLocked() ? 'opacity-75' : '' }}">
                                    </div>
                                    <div>
                                        <label class="text-xs text-slate-500 mb-1 block">End Time</label>
                                        <input type="time" name="shift_end"
                                               value="{{ $contract->shift_schedule['end_time'] ?? '18:00' }}"
                                               {{ $contract->isLocked() ? 'disabled' : '' }}
                                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2.5 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500 {{ $contract->isLocked() ? 'opacity-75' : '' }}">
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                                        <label class="cursor-pointer {{ $contract->isLocked() ? 'pointer-events-none' : '' }}">
                                            <input type="checkbox" name="shift_days[]" value="{{ $day }}"
                                                   {{ in_array($day, $contract->shift_schedule['days'] ?? []) ? 'checked' : '' }}
                                                   {{ $contract->isLocked() ? 'disabled' : '' }}
                                                   class="hidden peer">
                                            <span class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all
                                                   peer-checked:bg-emerald-500/20 peer-checked:text-emerald-400 peer-checked:border-emerald-500/30
                                                   bg-slate-900/50 text-slate-500 border-slate-700/50 hover:border-slate-600">
                                                {{ $day }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Custom Clauses --}}
                            <div>
                                <label class="block text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Custom Clauses & Notes</label>
                                <textarea name="custom_clauses" rows="4"
                                          {{ $contract->isLocked() ? 'disabled' : '' }}
                                          class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500 placeholder-slate-600 {{ $contract->isLocked() ? 'opacity-75' : '' }}"
                                          placeholder="Add travel fees, specific dietary requirements, overnight policies, or any other custom terms...">{{ old('custom_clauses', $contract->custom_clauses) }}</textarea>
                            </div>

                            {{-- Save Draft Button --}}
                            @if(!$contract->isLocked())
                                <button type="submit"
                                        class="w-full px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold rounded-xl shadow-lg hover:shadow-emerald-500/25 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                    Save Draft
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            {{-- ══════ Signature Section ══════ --}}
            <div class="bg-slate-800/50 backdrop-blur-xl rounded-2xl border border-white/5 p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-sm">Dual-Authentication Signature</h3>
                        <p class="text-slate-500 text-xs">Both parties must sign to finalize this agreement</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nurse Signature Card --}}
                    <div class="p-5 rounded-xl border {{ $contract->nurse_signature_date ? 'bg-green-500/5 border-green-500/20' : 'bg-slate-900/50 border-slate-700/50' }}">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-bold">Service Provider</p>
                            @if($contract->nurse_signature_date)
                                <span class="text-[10px] text-green-400 font-mono">{{ $contract->nurse_signature_date->format('M d, Y H:i') }}</span>
                            @endif
                        </div>
                        <p class="text-white font-semibold mb-1">{{ $contract->assignment->nurseProfile->full_name }}</p>

                        @if($contract->nurse_signature_date)
                            <div class="flex items-center gap-2 text-green-400 text-sm font-bold">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                Digitally Signed
                            </div>
                        @elseif($isNurse && !$contract->isLocked())
                            <form action="{{ route('agreements.sign', $contract->id) }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit"
                                        class="w-full px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-bold rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Confirm & Sign
                                </button>
                            </form>
                        @else
                            <p class="text-yellow-500 text-sm flex items-center gap-1.5 mt-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Awaiting Signature
                            </p>
                        @endif
                    </div>

                    {{-- Patient Signature Card --}}
                    <div class="p-5 rounded-xl border {{ $contract->patient_signature_date ? 'bg-green-500/5 border-green-500/20' : 'bg-slate-900/50 border-slate-700/50' }}">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-bold">Client / Guardian</p>
                            @if($contract->patient_signature_date)
                                <span class="text-[10px] text-green-400 font-mono">{{ $contract->patient_signature_date->format('M d, Y H:i') }}</span>
                            @endif
                        </div>
                        <p class="text-white font-semibold mb-1">{{ $contract->assignment->patientProfile->user->name }}</p>

                        @if($contract->patient_signature_date)
                            <div class="flex items-center gap-2 text-green-400 text-sm font-bold">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                Digitally Signed
                            </div>
                        @elseif($isPatient && !$contract->isLocked())
                            <form action="{{ route('agreements.sign', $contract->id) }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit"
                                        class="w-full px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-bold rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Confirm & Sign
                                </button>
                            </form>
                        @else
                            <p class="text-yellow-500 text-sm flex items-center gap-1.5 mt-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Awaiting Signature
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Post-Signature Notification --}}
                @if($contract->nurse_signature_date && !$contract->patient_signature_date && $isPatient)
                    <div class="mt-6 p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl flex items-center gap-3">
                        <svg class="w-6 h-6 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="text-blue-400 font-bold text-sm">Nurse has signed this agreement</p>
                            <p class="text-blue-400/70 text-xs">Please review all terms carefully and sign to finalize the Dynamic Service Accord.</p>
                        </div>
                    </div>
                @endif

                @if(!$contract->nurse_signature_date && $contract->patient_signature_date && $isNurse)
                    <div class="mt-6 p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl flex items-center gap-3">
                        <svg class="w-6 h-6 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="text-blue-400 font-bold text-sm">Patient has signed this agreement</p>
                            <p class="text-blue-400/70 text-xs">Please review all terms carefully and sign to finalize the Dynamic Service Accord.</p>
                        </div>
                    </div>
                @endif

                @if(!$contract->isLocked())
                    <p class="text-slate-600 text-xs mt-4 text-center">
                        ⚠ Editing any terms after signing will void all existing signatures. Both parties must re-sign the updated version.
                    </p>
                @endif

                {{-- Download PDF Button (only when fully signed) --}}
                @if($contract->isFullySigned())
                    <div class="mt-6 flex justify-center">
                        <a href="{{ route('agreements.pdf', $contract->id) }}"
                           class="px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold rounded-xl shadow-lg hover:shadow-green-500/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Download Signed Agreement (PDF)
                        </a>
                    </div>
                @endif

                {{-- Edit Request Button (only when locked and no pending request) --}}
                @if($contract->isLocked() && !$contract->isEditRequested())
                    <div class="mt-4 flex justify-center">
                        <form action="{{ route('agreements.edit.request', $contract->id) }}" method="POST" onsubmit="return confirm('Requesting to edit will eventually void all signatures if approved. Continue?');">
                            @csrf
                            <button type="submit" class="text-slate-400 hover:text-white text-sm underline decoration-slate-600 hover:decoration-white underline-offset-4 transition-all">
                                Request to Edit Agreement
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, 0.3); border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(99, 102, 241, 0.5); }
        [x-cloak] { display: none !important; }
    </style>
</x-dynamic-component>
