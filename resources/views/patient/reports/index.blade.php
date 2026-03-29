<x-patient-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-12" x-data="reportCenter()" x-init="init()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div
                        class="inline-flex items-center justify-center p-3 mb-3 rounded-xl bg-indigo-500/20 text-indigo-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold text-white mb-1">Clinical Report Center</h1>
                    <p class="text-slate-400 text-sm">Multi-period synthesis engine — Powered by CareConnect AI</p>
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-800 border border-slate-700 mt-2">
                        <span class="text-slate-400 text-xs font-bold uppercase tracking-wider">Patient ID:</span>
                        <span class="text-white font-mono font-bold text-sm">{{ $patientProfile->uid }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('patient.health.index', $patientProfile) }}"
                        class="px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-slate-300 hover:text-white hover:bg-slate-700 transition text-sm font-medium flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Health Tracker
                    </a>
                    <a :href="pdfUrl()" target="_blank"
                        class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-xl text-sm font-bold transition flex items-center gap-2 shadow-lg shadow-indigo-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Download PDF Report
                    </a>
                </div>
            </div>

            <!-- Date Range Selector -->
            <div class="mb-8 bg-slate-800/60 backdrop-blur-md border border-slate-700/50 rounded-2xl p-5">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Observation Window</span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="p in periods" :key="p.value">
                            <button @click="selectPeriod(p.value)"
                                :class="activePeriod === p.value ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg shadow-indigo-500/20 border-indigo-500/50' : 'bg-slate-700/50 text-slate-300 hover:bg-slate-700 hover:text-white border-slate-600/50'"
                                class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 border">
                                <span x-text="p.label"></span>
                            </button>
                        </template>
                    </div>
                    <!-- Custom Date Fields -->
                    <div x-show="activePeriod === 'custom'" x-transition class="flex items-center gap-2 ml-auto">
                        <input type="date" x-model="customStart"
                            class="bg-slate-700 border border-slate-600 text-white text-sm rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <span class="text-slate-500">to</span>
                        <input type="date" x-model="customEnd"
                            class="bg-slate-700 border border-slate-600 text-white text-sm rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <button @click="fetchReport()"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-bold transition">Go</button>
                    </div>
                    <!-- Loading Indicator -->
                    <div x-show="loading" class="ml-auto flex items-center gap-2 text-indigo-400 text-sm">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                        </svg>
                        Analyzing...
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-4 text-xs text-slate-500">
                    <span x-text="'Period: ' + reportData.period.start + ' → ' + reportData.period.end"></span>
                    <span x-text="reportData.record_count + ' records analyzed'"></span>
                    <span x-text="reportData.period.days + ' day observation window'"></span>
                </div>
            </div>

            <!-- AI Summary Banner -->
            <div class="mb-8 rounded-2xl p-6 border relative overflow-hidden" :class="{
                    'bg-green-500/10 border-green-500/20': reportData.ai_summary.status === 'stable',
                    'bg-amber-500/10 border-amber-500/20': reportData.ai_summary.status === 'attention',
                    'bg-red-500/10 border-red-500/20': reportData.ai_summary.status === 'critical',
                    'bg-slate-500/10 border-slate-500/20': reportData.ai_summary.status === 'no_data',
                }">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <svg class="w-24 h-24" :class="{
                        'text-green-500': reportData.ai_summary.status === 'stable',
                        'text-amber-500': reportData.ai_summary.status === 'attention',
                        'text-red-500': reportData.ai_summary.status === 'critical',
                        'text-slate-500': reportData.ai_summary.status === 'no_data',
                    }" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" />
                    </svg>
                </div>
                <div class="flex items-start gap-4 relative z-10">
                    <div class="p-3 rounded-full shadow-lg" :class="{
                        'bg-green-500 text-white shadow-green-500/30': reportData.ai_summary.status === 'stable',
                        'bg-amber-500 text-white shadow-amber-500/30 animate-pulse': reportData.ai_summary.status === 'attention',
                        'bg-red-500 text-white shadow-red-500/30 animate-pulse': reportData.ai_summary.status === 'critical',
                        'bg-slate-500 text-white shadow-slate-500/30': reportData.ai_summary.status === 'no_data',
                    }">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <template x-if="reportData.ai_summary.status === 'stable'">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </template>
                            <template x-if="reportData.ai_summary.status !== 'stable'">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </template>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-white mb-1" x-text="reportData.ai_summary.title"></h3>
                        <p class="text-sm font-medium leading-relaxed" :class="{
                            'text-green-200': reportData.ai_summary.status === 'stable',
                            'text-amber-200': reportData.ai_summary.status === 'attention',
                            'text-red-200': reportData.ai_summary.status === 'critical',
                            'text-slate-300': reportData.ai_summary.status === 'no_data',
                        }" x-text="reportData.ai_summary.message"></p>
                        <!-- Highlights -->
                        <div class="mt-3 flex flex-wrap gap-2">
                            <template x-for="h in reportData.ai_summary.highlights" :key="h.text">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold border" :class="{
                                        'bg-blue-500/10 text-blue-300 border-blue-500/20': h.type === 'info',
                                        'bg-green-500/10 text-green-300 border-green-500/20': h.type === 'success',
                                        'bg-amber-500/10 text-amber-300 border-amber-500/20': h.type === 'warning',
                                        'bg-red-500/10 text-red-300 border-red-500/20': h.type === 'danger',
                                    }" x-text="h.text"></span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Vital Snapshot -->
            <div class="flex items-center gap-3 mb-5">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-indigo-500/30 to-transparent"></div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Vital Snapshot — Period Averages
                </span>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-indigo-500/30 to-transparent"></div>
            </div>

            <!-- Vital Snapshot Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4 mb-8" id="vitalCardsGrid">
                <template x-for="(vital, key) in reportData.vitals" :key="key">
                    <div class="group relative p-5 rounded-2xl border backdrop-blur-md transition-all duration-500 hover:-translate-y-1 hover:shadow-xl overflow-hidden"
                        :class="vitalCardClasses(vital)">
                        <!-- Glow -->
                        <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full blur-2xl opacity-20"
                            :class="'bg-' + vital.color + '-500'"></div>
                        <!-- Bottom Bar -->
                        <div class="absolute bottom-0 left-0 w-full h-0.5 opacity-60"
                            :class="'bg-gradient-to-r from-' + vital.color + '-500 to-' + vital.color + '-400'"></div>

                        <div class="relative z-10">
                            <!-- Header -->
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-bold uppercase tracking-wider"
                                    :class="'text-' + vital.color + '-300/70'" x-text="vital.label"></h4>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border" :class="{
                                        'bg-green-500/20 text-green-300 border-green-500/30': vital.status === 'normal',
                                        'bg-amber-500/20 text-amber-300 border-amber-500/30': vital.status === 'warning',
                                        'bg-red-500/20 text-red-300 border-red-500/30': vital.status === 'critical',
                                        'bg-slate-500/20 text-slate-400 border-slate-500/30': vital.status === 'no_data',
                                    }"
                                    x-text="vital.status === 'no_data' ? 'No Data' : vital.status.charAt(0).toUpperCase() + vital.status.slice(1)"></span>
                            </div>

                            <!-- Average Value + Trend -->
                            <div class="flex items-end gap-2 mb-2">
                                <span class="text-3xl font-extrabold text-white"
                                    x-text="vital.avg !== null ? vital.avg : '--'"></span>
                                <span class="text-xs font-medium mb-1" :class="'text-' + vital.color + '-400/50'"
                                    x-text="vital.unit"></span>
                                <!-- Trend Arrow -->
                                <template
                                    x-if="reportData.trends[key] && reportData.trends[key].direction !== 'stable'">
                                    <span
                                        class="ml-auto flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold"
                                        :class="{
                                            'bg-green-500/20 text-green-300': reportData.trends[key].is_improving,
                                            'bg-red-500/20 text-red-300': !reportData.trends[key].is_improving,
                                        }">
                                        <span x-text="reportData.trends[key].arrow"></span>
                                        <span x-text="reportData.trends[key].change_pct + '%'"></span>
                                    </span>
                                </template>
                                <template
                                    x-if="reportData.trends[key] && reportData.trends[key].direction === 'stable' && vital.status !== 'no_data'">
                                    <span
                                        class="ml-auto px-2 py-0.5 rounded-full text-xs font-bold bg-slate-500/20 text-slate-400">→
                                        Stable</span>
                                </template>
                            </div>

                            <!-- Min / Max Range -->
                            <div class="flex items-center gap-3 text-[10px] text-slate-400">
                                <span>Min: <span class="text-white font-semibold"
                                        x-text="vital.min !== null ? vital.min : '-'"></span></span>
                                <div class="flex-1 h-1 bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full" :class="'bg-' + vital.color + '-500'"
                                        :style="vital.min !== null && vital.max !== null && vital.max > vital.min ? 'width:' + ((vital.avg - vital.min) / (vital.max - vital.min) * 100) + '%' : 'width:50%'">
                                    </div>
                                </div>
                                <span>Max: <span class="text-white font-semibold"
                                        x-text="vital.max !== null ? vital.max : '-'"></span></span>
                            </div>

                            <!-- Normal Range -->
                            <div class="mt-2 text-[10px] text-slate-500">
                                Normal: <span x-text="vital.normalLabel"></span> <span x-text="vital.unit"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Section: Activity Heatmap -->
            <div class="flex items-center gap-3 mb-5">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-amber-500/30 to-transparent"></div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Alert Activity Heatmap
                </span>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-amber-500/30 to-transparent"></div>
            </div>

            <div class="mb-8 bg-slate-800/60 backdrop-blur-md border border-slate-700/50 rounded-2xl p-5">
                <div class="flex flex-wrap gap-1.5" id="heatmapContainer">
                    <template x-for="day in reportData.heatmap" :key="day.date">
                        <div class="group relative">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-[9px] font-bold cursor-default transition-all hover:scale-125"
                                :class="{
                                    'bg-slate-700/50 text-slate-500': day.alert_count === 0 && day.record_count === 0,
                                    'bg-green-500/20 text-green-300 border border-green-500/20': day.alert_count === 0 && day.record_count > 0,
                                    'bg-amber-500/20 text-amber-300 border border-amber-500/20': day.alert_count >= 1 && day.alert_count <= 3,
                                    'bg-orange-500/30 text-orange-300 border border-orange-500/30': day.alert_count >= 4 && day.alert_count <= 6,
                                    'bg-red-500/30 text-red-300 border border-red-500/30 animate-pulse': day.alert_count > 6,
                                }" x-text="day.day_label.split(' ')[1]">
                            </div>
                            <!-- Tooltip -->
                            <div
                                class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-36 bg-slate-900 border border-slate-700 rounded-lg p-2 text-[10px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 shadow-xl pointer-events-none">
                                <div class="text-white font-bold" x-text="day.day_label"></div>
                                <div class="text-slate-400" x-text="day.record_count + ' records logged'"></div>
                                <div :class="day.alert_count > 0 ? 'text-amber-400' : 'text-green-400'"
                                    x-text="day.alert_count + ' alert(s)'"></div>
                            </div>
                        </div>
                    </template>
                </div>
                <!-- Legend -->
                <div class="flex items-center gap-4 mt-4 text-[10px] text-slate-500">
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded bg-slate-700/50"></div> No Data
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded bg-green-500/30"></div> Clean
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded bg-amber-500/30"></div> 1-3 Alerts
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded bg-orange-500/40"></div> 4-6 Alerts
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded bg-red-500/40"></div> 7+ Alerts
                    </div>
                </div>
            </div>

            <!-- Section: Threshold Breaches -->
            <div class="flex items-center gap-3 mb-5">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-red-500/30 to-transparent"></div>
                <span class="text-xs font-bold uppercase tracking-widest text-red-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Clinical Excursions
                </span>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-red-500/30 to-transparent"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 mb-8">
                <template x-for="(alert, key) in reportData.alerts" :key="key">
                    <div class="p-4 rounded-xl border backdrop-blur-md"
                        :class="alert.excursion_count > 0 ? 'bg-red-500/5 border-red-500/20' : 'bg-slate-800/50 border-slate-700/50'">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400"
                                x-text="alert.label"></span>
                            <span class="text-lg font-extrabold"
                                :class="alert.excursion_count > 0 ? 'text-red-400' : 'text-green-400'"
                                x-text="alert.excursion_count"></span>
                        </div>
                        <div class="text-[10px] text-slate-500" x-text="'out of ' + alert.total_readings + ' readings'">
                        </div>
                        <div class="mt-2 h-1 bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                :class="alert.excursion_count > 0 ? 'bg-red-500' : 'bg-green-500'"
                                :style="alert.total_readings > 0 ? 'width:' + (alert.excursion_count / alert.total_readings * 100) + '%' : 'width:0'">
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Section: Trend Charts -->
            <div class="flex items-center gap-3 mb-5">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-violet-500/30 to-transparent"></div>
                <span class="text-xs font-bold uppercase tracking-widest text-violet-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                    Period Trend Charts
                </span>
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-violet-500/30 to-transparent"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                    <h3 class="text-white font-bold mb-4 text-sm">Blood Pressure Trend</h3>
                    <canvas id="reportBpChart" height="200"></canvas>
                </div>
                <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                    <h3 class="text-white font-bold mb-4 text-sm">Heart Rate & SpO2</h3>
                    <canvas id="reportHrSpO2Chart" height="200"></canvas>
                </div>
                <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                    <h3 class="text-white font-bold mb-4 text-sm">Blood Sugar</h3>
                    <canvas id="reportSugarChart" height="200"></canvas>
                </div>
                <div class="bg-slate-800/50 border border-slate-700 rounded-2xl p-6">
                    <h3 class="text-white font-bold mb-4 text-sm">Temperature & Respiratory Rate</h3>
                    <canvas id="reportTempRespChart" height="200"></canvas>
                </div>
            </div>

        </div>
    </div>

    <script>
        function reportCenter() {
            return {
                loading: false,
                activePeriod: '{{ $defaultPeriod }}',
                customStart: '',
                customEnd: '',
                patientProfileId: '{{ $patientProfile->id }}',
                periods: [
                    { value: '7', label: 'Last 7 Days' },
                    { value: '30', label: 'Last 30 Days' },
                    { value: '90', label: 'Last 90 Days' },
                    { value: 'custom', label: 'Custom Range' },
                ],
                reportData: @json($report),
                charts: {},

                init() {
                    this.$nextTick(() => this.renderCharts());
                },

                selectPeriod(period) {
                    this.activePeriod = period;
                    if (period !== 'custom') {
                        this.fetchReport();
                    }
                },

                async fetchReport() {
                    this.loading = true;
                    try {
                        const body = { period: this.activePeriod };
                        if (this.activePeriod === 'custom') {
                            body.start_date = this.customStart;
                            body.end_date = this.customEnd;
                        }
                        const response = await fetch(`/patient/reports/${this.patientProfileId}/generate`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(body),
                        });
                        if (!response.ok) throw new Error('Failed to fetch report');
                        this.reportData = await response.json();
                        this.$nextTick(() => this.renderCharts());
                    } catch (err) {
                        console.error('Report fetch error:', err);
                    } finally {
                        this.loading = false;
                    }
                },

                pdfUrl() {
                    let url = `/patient/reports/${this.patientProfileId}/export-pdf?period=${this.activePeriod}`;
                    if (this.activePeriod === 'custom') {
                        url += `&start_date=${this.customStart}&end_date=${this.customEnd}`;
                    }
                    return url;
                },

                vitalCardClasses(vital) {
                    const colorMap = {
                        rose: 'border-rose-500/20 bg-gradient-to-br from-rose-950/30 via-slate-900/60 to-pink-950/30',
                        pink: 'border-pink-500/20 bg-gradient-to-br from-pink-950/30 via-slate-900/60 to-rose-950/30',
                        green: 'border-green-500/20 bg-gradient-to-br from-green-950/30 via-slate-900/60 to-emerald-950/30',
                        sky: 'border-sky-500/20 bg-gradient-to-br from-sky-950/30 via-slate-900/60 to-blue-950/30',
                        purple: 'border-purple-500/20 bg-gradient-to-br from-purple-950/30 via-slate-900/60 to-fuchsia-950/30',
                        red: 'border-red-500/20 bg-gradient-to-br from-red-950/30 via-slate-900/60 to-orange-950/30',
                        cyan: 'border-cyan-500/20 bg-gradient-to-br from-cyan-950/30 via-slate-900/60 to-teal-950/30',
                        orange: 'border-orange-500/20 bg-gradient-to-br from-orange-950/30 via-slate-900/60 to-red-950/30',
                        indigo: 'border-indigo-500/20 bg-gradient-to-br from-indigo-950/30 via-slate-900/60 to-violet-950/30',
                        amber: 'border-amber-500/20 bg-gradient-to-br from-amber-950/30 via-slate-900/60 to-yellow-950/30',
                    };
                    return colorMap[vital.color] || colorMap.sky;
                },

                renderCharts() {
                    // Destroy existing charts
                    Object.values(this.charts).forEach(c => c.destroy());
                    this.charts = {};

                    const cd = this.reportData.chart_data;
                    if (!cd || !cd.labels || cd.labels.length === 0) return;

                    const labels = cd.labels;
                    const defaults = {
                        responsive: true,
                        plugins: { legend: { labels: { color: '#94a3b8', font: { size: 11 } } } },
                        scales: {
                            x: { ticks: { color: '#64748b', font: { size: 10 } }, grid: { color: 'rgba(51,65,85,0.5)' } },
                            y: { ticks: { color: '#64748b', font: { size: 10 } }, grid: { color: 'rgba(51,65,85,0.5)' } }
                        }
                    };

                    // BP Chart
                    const bpEl = document.getElementById('reportBpChart');
                    if (bpEl) {
                        this.charts.bp = new Chart(bpEl, {
                            type: 'line',
                            data: {
                                labels,
                                datasets: [
                                    { label: 'Systolic', data: cd.bp_systolic, borderColor: '#f43f5e', backgroundColor: 'rgba(244,63,94,0.1)', tension: 0.4, fill: true },
                                    { label: 'Diastolic', data: cd.bp_diastolic, borderColor: '#ec4899', backgroundColor: 'rgba(236,72,153,0.1)', tension: 0.4, fill: true },
                                ]
                            },
                            options: defaults
                        });
                    }

                    // HR & SpO2 Chart
                    const hrEl = document.getElementById('reportHrSpO2Chart');
                    if (hrEl) {
                        this.charts.hr = new Chart(hrEl, {
                            type: 'line',
                            data: {
                                labels,
                                datasets: [
                                    { label: 'Heart Rate', data: cd.heart_rate, borderColor: '#4ade80', backgroundColor: 'rgba(74,222,128,0.1)', tension: 0.4, fill: true, yAxisID: 'y' },
                                    { label: 'SpO2', data: cd.oxygen, borderColor: '#38bdf8', backgroundColor: 'rgba(56,189,248,0.1)', tension: 0.4, fill: true, yAxisID: 'y1' },
                                ]
                            },
                            options: {
                                ...defaults,
                                scales: {
                                    ...defaults.scales,
                                    y1: { position: 'right', min: 85, max: 100, ticks: { color: '#64748b' }, grid: { display: false } }
                                }
                            }
                        });
                    }

                    // Blood Sugar Chart
                    const sugarEl = document.getElementById('reportSugarChart');
                    if (sugarEl) {
                        this.charts.sugar = new Chart(sugarEl, {
                            type: 'line',
                            data: {
                                labels,
                                datasets: [
                                    { label: 'Blood Sugar', data: cd.blood_sugar, borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,0.1)', tension: 0.4, fill: true },
                                ]
                            },
                            options: defaults
                        });
                    }

                    // Temp & Respiratory
                    const tempEl = document.getElementById('reportTempRespChart');
                    if (tempEl) {
                        this.charts.temp = new Chart(tempEl, {
                            type: 'line',
                            data: {
                                labels,
                                datasets: [
                                    { label: 'Temperature (°C)', data: cd.temperature, borderColor: '#a855f7', backgroundColor: 'rgba(168,85,247,0.1)', tension: 0.4, fill: true, yAxisID: 'y' },
                                    { label: 'Resp Rate', data: cd.respiratory_rate, borderColor: '#22d3ee', backgroundColor: 'rgba(34,211,238,0.1)', tension: 0.4, fill: true, yAxisID: 'y1' },
                                ]
                            },
                            options: {
                                ...defaults,
                                scales: {
                                    ...defaults.scales,
                                    y1: { position: 'right', ticks: { color: '#64748b' }, grid: { display: false } }
                                }
                            }
                        });
                    }
                },
            };
        }
    </script>
</x-patient-layout>