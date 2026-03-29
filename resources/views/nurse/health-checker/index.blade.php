<x-nurse-layout>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js (usually in layout, but ensuring x-data works) -->

    <div class="py-12" x-data="{ tab: 'charts' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('active_patient_id'))
                <!-- Active Session Banner -->
                <div
                    class="bg-gradient-to-r from-emerald-500/20 to-teal-500/20 border border-emerald-500/30 rounded-2xl p-6 backdrop-blur-md flex flex-col md:flex-row items-center justify-between gap-4 shadow-lg shadow-emerald-500/10 mb-8">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-emerald-500/20 rounded-full text-emerald-400 animate-pulse">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">Active Session: {{ session('active_patient_name') }}
                            </h2>
                            <p class="text-emerald-200 text-sm font-mono tracking-wider">ID:
                                {{ session('active_patient_uid') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <a href="{{ route('nurse.health.create') }}"
                            class="flex-1 md:flex-none py-3 px-6 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/20 transition-all transform hover:scale-105 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-3-3v6m-9-2a9 9 0 1118 0 9 9 0 01-18 0z" />
                            </svg>
                            Log Vitals
                        </a>
                        <form action="{{ route('nurse.patient.disconnect') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="py-3 px-6 bg-red-500/20 hover:bg-red-500/30 text-red-300 border border-red-500/30 font-semibold rounded-xl transition-all">
                                End Session
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Insights Cards -->
                @php
                    $latest = $records->first();
                    $isBpHealthy = $latest && $latest->bp_systolic < 130 && $latest->bp_diastolic < 85;
                    $isOxyHealthy = $latest && $latest->oxygen_saturation >= 95;
                    $avgSugar = $records->avg('blood_sugar_value');
                    $isHeartRateHealthy = $latest && $latest->pulse_rate >= 60 && $latest->pulse_rate <= 100;
                    $isTempHealthy = $latest && $latest->body_temperature >= 36.1 && $latest->body_temperature <= 37.2;
                    $isRespHealthy = $latest && $latest->respiratory_rate >= 12 && $latest->respiratory_rate <= 20;
                @endphp
                <!-- AI Summary Banner -->
                <div
                    class="mb-8 rounded-2xl p-6 border {{ $aiSummary['color'] === 'green' ? 'bg-green-500/10 border-green-500/20' : 'bg-red-500/10 border-red-500/20' }} backdrop-blur-md relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <svg class="w-24 h-24 {{ $aiSummary['color'] === 'green' ? 'text-green-500' : 'text-red-500' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" />
                        </svg>
                    </div>
                    <div class="flex items-start gap-4 relative z-10">
                        <div
                            class="p-3 rounded-full {{ $aiSummary['color'] === 'green' ? 'bg-green-500 text-white shadow-lg shadow-green-500/30' : 'bg-red-500 text-white shadow-lg shadow-red-500/30 animate-pulse' }}">
                            @if($aiSummary['color'] === 'green')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-1">AI Health Summary</h3>
                            <p
                                class="{{ $aiSummary['color'] === 'green' ? 'text-green-200' : 'text-red-200' }} text-sm font-medium">
                                {{ $aiSummary['message'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Section Label: Core Vitals -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-px flex-1 bg-gradient-to-r from-transparent via-rose-500/30 to-transparent"></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-rose-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        Core Vitals
                    </span>
                    <div class="h-px flex-1 bg-gradient-to-r from-transparent via-rose-500/30 to-transparent"></div>
                </div>

                <!-- Core Vitals Row 1: BP, Heart Rate, SpO2 -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                    <!-- Blood Pressure Card -->
                    @php $status = $vitalStatuses['bp'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'icon' => 'minus-circle', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-rose-500/20 bg-gradient-to-br from-rose-950/40 via-slate-900/60 to-pink-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-rose-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-rose-500/10 rounded-full blur-2xl group-hover:bg-rose-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-rose-500 via-pink-400 to-rose-600 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-rose-400" stroke-dasharray="{{ $status['pct'] ?? 0 }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(244,63,94,0.5))" />
                                </svg>
                                <div class="text-rose-400 drop-shadow-[0_0_6px_rgba(244,63,94,0.4)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-rose-500/20 to-pink-500/20 text-rose-300 border border-rose-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-rose-300/70 text-sm font-semibold tracking-wide uppercase">Blood Pressure</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-4xl font-extrabold bg-gradient-to-r from-rose-300 to-pink-200 bg-clip-text text-transparent">{{ $latest->bp_systolic ?? '--' }}/{{ $latest->bp_diastolic ?? '--' }}</span>
                                <span class="text-sm text-rose-400/50 font-medium">mmHg</span>
                            </div>
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-rose-500/30 text-rose-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] ?? 'Monitor regularly.' }} Target: 120/80
                            </div>
                        </div>
                    </div>

                    <!-- Heart Rate Card -->
                    @php $status = $vitalStatuses['heart_rate'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'icon' => 'minus-circle', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-green-500/20 bg-gradient-to-br from-green-950/40 via-slate-900/60 to-emerald-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-green-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-green-500/10 rounded-full blur-2xl group-hover:bg-green-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-green-500 via-emerald-400 to-green-600 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div
                                class="relative w-14 h-14 flex items-center justify-center {{ $status['level'] === 'critical' ? 'animate-pulse' : '' }}">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-green-400" stroke-dasharray="{{ $status['pct'] ?? 0 }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(74,222,128,0.5))" />
                                </svg>
                                <div class="text-green-400 drop-shadow-[0_0_6px_rgba(74,222,128,0.4)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-green-500/20 to-emerald-500/20 text-green-300 border border-green-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-green-300/70 text-sm font-semibold tracking-wide uppercase">Heart Rate</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-4xl font-extrabold bg-gradient-to-r from-green-300 to-emerald-200 bg-clip-text text-transparent">{{ $latest->pulse_rate ?? '--' }}</span>
                                <span class="text-sm text-green-400/50 font-medium">bpm</span>
                            </div>
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-green-500/30 text-green-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] }}. Avg: 60-100 bpm.
                            </div>
                        </div>
                    </div>

                    <!-- SpO2 Card -->
                    @php $status = $vitalStatuses['oxygen'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'icon' => 'minus-circle', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-sky-500/20 bg-gradient-to-br from-sky-950/40 via-slate-900/60 to-blue-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-sky-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-sky-500/10 rounded-full blur-2xl group-hover:bg-sky-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-sky-500 via-blue-400 to-sky-600 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-sky-400" stroke-dasharray="{{ $status['pct'] ?? 0 }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(56,189,248,0.5))" />
                                </svg>
                                <div class="text-sky-400 drop-shadow-[0_0_6px_rgba(56,189,248,0.4)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-sky-500/20 to-blue-500/20 text-sky-300 border border-sky-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-sky-300/70 text-sm font-semibold tracking-wide uppercase">SpO2</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-4xl font-extrabold bg-gradient-to-r from-sky-300 to-blue-200 bg-clip-text text-transparent">{{ $latest->oxygen_saturation ?? '--' }}</span>
                                <span class="text-sm text-sky-400/50 font-medium">%</span>
                            </div>
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-sky-500/30 text-sky-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] ?? 'Maintain > 95%' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Core Vitals Row 2: Temperature, Blood Sugar -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                    <!-- Temperature Card -->
                    @php $status = $vitalStatuses['temperature'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'icon' => 'minus-circle', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-purple-500/20 bg-gradient-to-br from-purple-950/40 via-slate-900/60 to-fuchsia-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-purple-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 via-fuchsia-400 to-purple-600 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-purple-400" stroke-dasharray="{{ $status['pct'] ?? 0 }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(192,132,252,0.5))" />
                                </svg>
                                <div class="text-purple-400 drop-shadow-[0_0_6px_rgba(192,132,252,0.4)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-purple-500/20 to-fuchsia-500/20 text-purple-300 border border-purple-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-purple-300/70 text-sm font-semibold tracking-wide uppercase">Temperature</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-4xl font-extrabold bg-gradient-to-r from-purple-300 to-fuchsia-200 bg-clip-text text-transparent">{{ $latest->body_temperature ?? '--' }}</span>
                                <span class="text-sm text-purple-400/50 font-medium">°C</span>
                            </div>
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-purple-500/30 text-purple-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] ?? 'Normal: 36.1 - 37.2°C' }}
                            </div>
                        </div>
                    </div>

                    <!-- Blood Sugar Card -->
                    @php $status = $vitalStatuses['blood_sugar'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'icon' => 'minus-circle', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-red-500/20 bg-gradient-to-br from-red-950/40 via-slate-900/60 to-orange-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-red-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-red-500 via-orange-400 to-red-600 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-red-400" stroke-dasharray="{{ $status['pct'] ?? 0 }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(248,113,113,0.5))" />
                                </svg>
                                <div class="text-red-400 drop-shadow-[0_0_6px_rgba(248,113,113,0.4)]">
                                    <svg class="w-6 h-6 {{ $status['animation'] ?? '' }}" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-red-500/20 to-orange-500/20 text-red-300 border border-red-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-red-300/70 text-sm font-semibold tracking-wide uppercase">Blood Sugar</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-4xl font-extrabold bg-gradient-to-r from-red-300 to-orange-200 bg-clip-text text-transparent">{{ $latest->blood_sugar_value ?? '--' }}</span>
                                <span class="text-sm text-red-400/50 font-medium">mg/dL</span>
                            </div>
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-red-500/30 text-red-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] ?? 'Normal: 70-100 mg/dL' }}
                            </div>
                        </div>
                    </div>
                </div><!-- Section Label: Clinical Assessments -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-px flex-1 bg-gradient-to-r from-transparent via-cyan-500/30 to-transparent"></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-cyan-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Clinical Assessments
                    </span>
                    <div class="h-px flex-1 bg-gradient-to-r from-transparent via-cyan-500/30 to-transparent"></div>
                </div>

                <!-- Clinical Assessments Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Respiratory Rate -->
                    @php $status = $vitalStatuses['respiratory_rate'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-cyan-500/20 bg-gradient-to-br from-cyan-950/40 via-slate-900/60 to-teal-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-cyan-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-cyan-500/10 rounded-full blur-2xl group-hover:bg-cyan-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-500 via-teal-400 to-cyan-600 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-cyan-400" stroke-dasharray="{{ $status['pct'] }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(34,211,238,0.5))" />
                                </svg>
                                <div class="text-cyan-400 drop-shadow-[0_0_6px_rgba(34,211,238,0.4)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-cyan-500/20 to-teal-500/20 text-cyan-300 border border-cyan-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-cyan-300/70 text-sm font-semibold tracking-wide uppercase">Respiratory Rate</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-4xl font-extrabold bg-gradient-to-r from-cyan-300 to-teal-200 bg-clip-text text-transparent">{{ $latest->respiratory_rate ?? '--' }}</span>
                                <span class="text-sm text-cyan-400/50 font-medium">br/min</span>
                            </div>
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-cyan-500/30 text-cyan-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] }}. Normal: 12-20 br/min
                            </div>
                        </div>
                    </div>

                    <!-- Pain Assessment -->
                    @php $status = $vitalStatuses['pain'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-orange-500/20 bg-gradient-to-br from-orange-950/40 via-slate-900/60 to-red-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-orange-500/10 rounded-full blur-2xl group-hover:bg-orange-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-orange-400" stroke-dasharray="{{ $status['pct'] }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(251,146,60,0.5))" />
                                </svg>
                                <div class="text-orange-400 drop-shadow-[0_0_6px_rgba(251,146,60,0.4)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-orange-500/20 to-red-500/20 text-orange-300 border border-orange-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-orange-300/70 text-sm font-semibold tracking-wide uppercase">Pain Level</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-4xl font-extrabold bg-gradient-to-r from-yellow-300 via-orange-300 to-red-300 bg-clip-text text-transparent">{{ $latest && $latest->pain_level !== null ? $latest->pain_level : '--' }}</span>
                                <span class="text-sm text-orange-400/50 font-medium">/10</span>
                            </div>
                            @if($latest && $latest->pain_location)
                                <p class="text-xs text-orange-300/60 mt-1.5 flex items-center gap-1"><span
                                        class="inline-block w-1.5 h-1.5 rounded-full bg-orange-400 animate-pulse"></span>
                                    {{ $latest->pain_location }}</p>
                            @endif
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-orange-500/30 text-orange-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] }}
                            </div>
                        </div>
                    </div>

                    <!-- Mobility -->
                    @php $status = $vitalStatuses['mobility'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-emerald-500/20 bg-gradient-to-br from-emerald-950/40 via-slate-900/60 to-green-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 via-green-400 to-teal-500 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <svg class="absolute inset-0 w-full h-full -rotate-90 transform" viewBox="0 0 36 36">
                                    <path class="text-white/5"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3" />
                                    <path class="text-emerald-400" stroke-dasharray="{{ $status['pct'] }}, 100"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="currentColor" stroke-width="3"
                                        style="filter: drop-shadow(0 0 4px rgba(52,211,153,0.5))" />
                                </svg>
                                <div class="text-emerald-400 drop-shadow-[0_0_6px_rgba(52,211,153,0.4)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-emerald-500/20 to-green-500/20 text-emerald-300 border border-emerald-500/30">{{ $status['label'] }}</span>
                        </div>
                        <div class="mb-2 relative z-10">
                            <h4 class="text-emerald-300/70 text-sm font-semibold tracking-wide uppercase">Mobility</h4>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span
                                    class="text-3xl font-extrabold bg-gradient-to-r from-emerald-300 to-teal-200 bg-clip-text text-transparent">{{ $latest && $latest->mobility_status ? ucfirst($latest->mobility_status) : '--' }}</span>
                            </div>
                            @if($latest && $latest->mobility_distance)
                                <p class="text-xs text-emerald-300/60 mt-1.5 flex items-center gap-1"><span
                                        class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    {{ $latest->mobility_distance }}m walked</p>
                            @endif
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-emerald-500/30 text-emerald-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Label: Daily Wellness -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-px flex-1 bg-gradient-to-r from-transparent via-violet-500/30 to-transparent"></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-violet-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        Daily Wellness
                    </span>
                    <div class="h-px flex-1 bg-gradient-to-r from-transparent via-violet-500/30 to-transparent"></div>
                </div>

                <!-- Wellness Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Sleep -->
                    @php $status = $vitalStatuses['sleep'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-indigo-500/20 bg-gradient-to-br from-indigo-950/40 via-slate-900/60 to-violet-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-indigo-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-indigo-500/10 rounded-full blur-2xl group-hover:bg-indigo-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 via-violet-400 to-purple-500 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="absolute top-3 right-16 w-1 h-1 bg-indigo-300/40 rounded-full animate-pulse"></div>
                        <div class="absolute top-6 right-24 w-0.5 h-0.5 bg-violet-300/30 rounded-full animate-pulse"
                            style="animation-delay: 0.5s"></div>
                        <div class="absolute top-4 right-32 w-1 h-1 bg-purple-300/20 rounded-full animate-pulse"
                            style="animation-delay: 1s"></div>
                        <div class="flex justify-between items-start mb-3 relative z-10">
                            <div
                                class="p-3 rounded-xl bg-gradient-to-br from-indigo-500/20 to-violet-500/20 border border-indigo-500/20 shadow-lg shadow-indigo-500/10">
                                <svg class="w-7 h-7 text-indigo-400 drop-shadow-[0_0_8px_rgba(129,140,248,0.4)]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-indigo-500/20 to-violet-500/20 text-indigo-300 border border-indigo-500/30">{{ $status['label'] }}</span>
                        </div>
                        <h4 class="text-indigo-300/70 text-sm font-semibold tracking-wide uppercase relative z-10">Sleep
                        </h4>
                        <div class="flex items-baseline gap-2 relative z-10 mt-1">
                            <span
                                class="text-4xl font-extrabold bg-gradient-to-r from-indigo-300 via-violet-200 to-purple-300 bg-clip-text text-transparent">{{ $latest->sleep_hours ?? '--' }}</span>
                            <span class="text-sm text-indigo-400/50 font-medium">hours</span>
                            @if($latest && $latest->sleep_quality)
                                <span
                                    class="ml-auto px-3 py-1 rounded-lg text-xs font-bold bg-gradient-to-r from-violet-500/20 to-purple-500/20 text-violet-300 border border-violet-500/20">{{ ucfirst($latest->sleep_quality) }}</span>
                            @endif
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-indigo-500/30 text-indigo-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] }}
                            </div>
                        </div>
                    </div>

                    <!-- Nutrition -->
                    @php $status = $vitalStatuses['nutrition'] ?? ['label' => 'No Data', 'color' => 'text-slate-400', 'bg_color' => 'bg-slate-500/10', 'border_color' => 'border-slate-500/20', 'level' => 'neutral', 'message' => 'No recent data', 'pct' => 0]; @endphp
                    <div
                        class="group relative p-6 rounded-2xl border border-amber-500/20 bg-gradient-to-br from-amber-950/40 via-slate-900/60 to-yellow-950/40 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-amber-500/10 overflow-hidden">
                        <div
                            class="absolute -top-12 -right-12 w-32 h-32 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-400/20 transition-all duration-700">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-amber-500 via-yellow-400 to-orange-500 opacity-60 group-hover:opacity-100 transition-opacity">
                        </div>
                        <div class="flex justify-between items-start mb-3 relative z-10">
                            <div
                                class="p-3 rounded-xl bg-gradient-to-br from-amber-500/20 to-yellow-500/20 border border-amber-500/20 shadow-lg shadow-amber-500/10">
                                <svg class="w-7 h-7 text-amber-400 drop-shadow-[0_0_8px_rgba(251,191,36,0.4)]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <span
                                class="px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-amber-500/20 to-yellow-500/20 text-amber-300 border border-amber-500/30">{{ $status['label'] }}</span>
                        </div>
                        <h4 class="text-amber-300/70 text-sm font-semibold tracking-wide uppercase relative z-10">Nutrition
                        </h4>
                        <div class="flex items-baseline gap-2 relative z-10 mt-1">
                            <span
                                class="text-4xl font-extrabold bg-gradient-to-r from-amber-300 via-yellow-200 to-orange-300 bg-clip-text text-transparent">{{ $latest->nutrition_calories ?? '--' }}</span>
                            <span class="text-sm text-amber-400/50 font-medium">kcal</span>
                            @if($latest && $latest->nutrition_hydration)
                                <span
                                    class="ml-auto px-3 py-1 rounded-lg text-xs font-bold bg-gradient-to-r from-sky-500/20 to-blue-500/20 text-sky-300 border border-sky-500/20 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                    {{ $latest->nutrition_hydration }}L
                                </span>
                            @endif
                        </div>
                        <div
                            class="absolute inset-x-4 -bottom-2 opacity-0 group-hover:opacity-100 group-hover:bottom-4 transition-all duration-300 pointer-events-none z-20">
                            <div
                                class="bg-slate-900/95 border border-amber-500/30 text-amber-200 text-xs p-3 rounded-lg shadow-2xl">
                                {{ $status['message'] }}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Controls -->
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <div class="flex bg-slate-800 p-1 rounded-lg">
                        <button @click="tab = 'charts'"
                            :class="{ 'bg-white text-slate-900 shadow': tab === 'charts', 'text-slate-400 hover:text-white': tab !== 'charts' }"
                            class="px-4 py-2 rounded-md text-sm font-medium transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                            </svg>
                            Charts
                        </button>
                        <button @click="tab = 'table'"
                            :class="{ 'bg-white text-slate-900 shadow': tab === 'table', 'text-slate-400 hover:text-white': tab !== 'table' }"
                            class="px-4 py-2 rounded-md text-sm font-medium transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Data Table
                        </button>
                    </div>
                    <a href="{{ route('nurse.reports.index', $patientProfile) }}"
                        class="px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg text-sm font-bold hover:from-purple-500 hover:to-indigo-500 transition flex items-center gap-2 shadow-lg shadow-purple-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Clinical Report Center
                    </a>
                    <a href="{{ route('nurse.health.create') }}"
                        class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-500 transition flex items-center gap-2 shadow-lg shadow-indigo-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Log New Entry
                    </a>
                </div>

                <!-- Charts View -->
                <div x-show="tab === 'charts'" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Blood Pressure Trend</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="bpChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Heart Rate & SpO2</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="heartOxyChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Blood Sugar</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="sugarChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Temperature</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="tempChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Respiratory Rate</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="respChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Pain Level</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="painChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Sleep Hours</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="sleepChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                            <h3 class="text-white font-bold mb-4">Nutrition (Calories)</h3>
                            <div class="relative h-64 w-full">
                                <canvas id="nutritionChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table View -->
                <div x-show="tab === 'table'" class="bg-slate-800/50 border border-slate-700 rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b border-slate-700">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Date</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">BP</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Heart Rate
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">SpO2</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Temp</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Sugar</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Resp Rate
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Pain</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Mobility</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Sleep</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Calories</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Notes</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/50">
                                @forelse($records as $record)
                                    <tr class="hover:bg-slate-700/30 transition">
                                        <td class="px-6 py-4 text-sm text-slate-300 whitespace-nowrap">
                                            {{ $record->log_timestamp->format('M d, Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->bp_systolic ?? '-' }}/{{ $record->bp_diastolic ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->pulse_rate ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->oxygen_saturation ?? '-' }}%
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->body_temperature ?? '-' }}°C
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->blood_sugar_value ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->respiratory_rate ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->pain_level !== null ? $record->pain_level . '/10' : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->mobility_status ? ucfirst($record->mobility_status) : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->sleep_hours ?? '-' }}h
                                        </td>
                                        <td class="px-6 py-4 text-sm text-white font-mono">
                                            {{ $record->nutrition_calories ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-400 max-w-xs truncate">
                                            {{ $record->notes ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('nurse.health.destroy', [$patientProfile, $record]) }}"
                                                method="POST" onsubmit="return confirm('Delete this record?');">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-400 hover:text-red-300 transition text-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" class="px-6 py-12 text-center text-slate-500">No health records
                                            yet. Start logging!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            @else
                <!-- Connect Patient Form -->
                <div class="bg-slate-800/50 border border-white/5 rounded-2xl p-8 backdrop-blur-md">
                    <h2 class="text-xl font-bold text-white mb-4">Start Patient Session</h2>
                    <form action="{{ route('nurse.patient.connect') }}" method="POST"
                        class="flex flex-col md:flex-row gap-4">
                        @csrf
                        <div class="flex-grow">
                            <label for="patient_uid" class="sr-only">Patient UID</label>
                            <input type="text" name="patient_uid" id="patient_uid"
                                placeholder="Enter Patient UID (e.g., CC-2026-0042)"
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-all"
                                required pattern="CC-\d{4}-\d+">
                        </div>
                        <button type="submit"
                            class="py-3 px-8 bg-primary-600 hover:bg-primary-500 text-white font-bold rounded-xl shadow-lg shadow-primary-500/20 transition-all transform hover:scale-105 whitespace-nowrap">
                            Connect
                        </button>
                    </form>
                    <p class="text-slate-500 text-sm mt-3">
                        <span class="text-primary-400">*</span> Ask the patient for the UID displayed at the top of their
                        Health Checker interface.
                    </p>
                </div>
            @endif
        </div>
    </div>

    @if(session('active_patient_id'))
        <!-- Chart.js Initialization -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const labels = @json($chartData['labels']);

                // Helper to create gradients
                const createGradient = (ctx, colorStop1, colorStop2) => {
                    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                    gradient.addColorStop(0, colorStop1);
                    gradient.addColorStop(1, colorStop2);
                    return gradient;
                };

                const chartDefaults = {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                color: '#94a3b8',
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 20,
                                font: { size: 12, weight: '600' }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleColor: '#94a3b8',
                            bodyColor: '#fff',
                            borderColor: 'rgba(255, 255, 255, 0.1)',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: true,
                            callbacks: {
                                labelPointStyle: function (context) {
                                    return {
                                        pointStyle: 'circle',
                                        rotation: 0
                                    };
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    scales: {
                        x: {
                            ticks: { color: '#64748b', font: { size: 10 } },
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: false,
                            ticks: { color: '#64748b', font: { size: 10 }, padding: 10 },
                            grid: { color: 'rgba(51,65,85,0.3)', drawBorder: false }
                        }
                    }
                };

                const commonDatasetProps = (color, bgColor) => ({
                    tension: 0.5,
                    fill: true,
                    backgroundColor: bgColor,
                    borderColor: color,
                    borderWidth: 3,
                    pointBackgroundColor: color,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: color,
                    pointHoverBorderWidth: 3,
                });

                // BP Chart
                const bpCtx = document.getElementById('bpChart').getContext('2d');
                new Chart(bpCtx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Systolic',
                                data: @json($chartData['bp_systolic']),
                                ...commonDatasetProps('#f43f5e', createGradient(bpCtx, 'rgba(244,63,94,0.3)', 'rgba(244,63,94,0.01)'))
                            },
                            {
                                label: 'Diastolic',
                                data: @json($chartData['bp_diastolic']),
                                ...commonDatasetProps('#ec4899', createGradient(bpCtx, 'rgba(236,72,153,0.3)', 'rgba(236,72,153,0.01)'))
                            }
                        ]
                    },
                    options: chartDefaults
                });

                // Heart Rate & SpO2 Chart
                const heartOxyCtx = document.getElementById('heartOxyChart').getContext('2d');
                new Chart(heartOxyCtx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Heart Rate',
                                data: @json($chartData['heart_rate']),
                                ...commonDatasetProps('#4ade80', createGradient(heartOxyCtx, 'rgba(74,222,128,0.3)', 'rgba(74,222,128,0.01)')),
                                yAxisID: 'y'
                            },
                            {
                                label: 'SpO2',
                                data: @json($chartData['oxygen']),
                                ...commonDatasetProps('#38bdf8', createGradient(heartOxyCtx, 'rgba(56,189,248,0.3)', 'rgba(56,189,248,0.01)')),
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        ...chartDefaults,
                        scales: {
                            ...chartDefaults.scales,
                            y1: {
                                position: 'right',
                                ticks: { color: '#64748b', font: { size: 10 } },
                                grid: { display: false }
                            }
                        }
                    }
                });

                // Sugar Chart
                const sugarCtx = document.getElementById('sugarChart').getContext('2d');
                new Chart(sugarCtx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Blood Sugar',
                                data: @json($chartData['blood_sugar']),
                                ...commonDatasetProps('#f87171', createGradient(sugarCtx, 'rgba(248,113,113,0.3)', 'rgba(248,113,113,0.01)'))
                            }
                        ]
                    },
                    options: chartDefaults
                });

                // Temperature Chart
                const tempCtx = document.getElementById('tempChart').getContext('2d');
                new Chart(tempCtx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Temp (°C)',
                                data: @json($chartData['temperature']),
                                ...commonDatasetProps('#c084fc', createGradient(tempCtx, 'rgba(192,132,252,0.3)', 'rgba(192,132,252,0.01)'))
                            }
                        ]
                    },
                    options: chartDefaults
                });

                // Resp Chart
                const respCtx = document.getElementById('respChart').getContext('2d');
                new Chart(respCtx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Resp Rate',
                                data: @json($chartData['respiratory_rate']),
                                ...commonDatasetProps('#22d3ee', createGradient(respCtx, 'rgba(34,211,238,0.3)', 'rgba(34,211,238,0.01)'))
                            }
                        ]
                    },
                    options: chartDefaults
                });

                // Pain Chart
                const painCtx = document.getElementById('painChart').getContext('2d');
                new Chart(painCtx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Pain Level',
                                data: @json($chartData['pain_level']),
                                ...commonDatasetProps('#fb923c', createGradient(painCtx, 'rgba(251,146,60,0.3)', 'rgba(251,146,60,0.01)'))
                            }
                        ]
                    },
                    options: {
                        ...chartDefaults,
                        scales: {
                            ...chartDefaults.scales,
                            y: { ...chartDefaults.scales.y, min: 0, max: 10 }
                        }
                    }
                });

                // Sleep Chart (Bar)
                const sleepCtx = document.getElementById('sleepChart').getContext('2d');
                new Chart(sleepCtx, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Sleep Hours',
                                data: @json($chartData['sleep_hours']),
                                backgroundColor: createGradient(sleepCtx, 'rgba(129,140,248,0.6)', 'rgba(129,140,248,0.1)'),
                                borderColor: '#818cf8',
                                borderWidth: 2,
                                borderRadius: 6,
                                hoverBackgroundColor: '#818cf8'
                            }
                        ]
                    },
                    options: chartDefaults
                });

                // Nutrition Chart (Bar)
                const nutritionCtx = document.getElementById('nutritionChart').getContext('2d');
                new Chart(nutritionCtx, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Calories',
                                data: @json($chartData['nutrition_calories']),
                                backgroundColor: createGradient(nutritionCtx, 'rgba(251,191,36,0.6)', 'rgba(251,191,36,0.1)'),
                                borderColor: '#fbbf24',
                                borderWidth: 2,
                                borderRadius: 6,
                                hoverBackgroundColor: '#fbbf24'
                            }
                        ]
                    },
                    options: chartDefaults
                });
            });
        </script>
    @endif
</x-nurse-layout>