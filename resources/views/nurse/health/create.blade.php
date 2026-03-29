<x-nurse-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-bold text-white">Log Health Data</h1>
                <div class="text-right">
                    <p class="text-sm text-slate-400">Logging for patient:</p>
                    <p class="text-xl font-bold text-emerald-400">{{ $patientProfile->patient_full_name }}</p>
                    <p class="text-xs text-slate-500 font-mono">{{ $patientProfile->uid }}</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-200">
                    <ul class="list-disc list-inside text-sm text-red-300 ml-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="glass-panel p-8 rounded-2xl border border-slate-700/50">
                <form method="POST" action="{{ route('nurse.health.store', $patientProfile) }}">
                    @csrf

                    <!-- Vitals Section -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-emerald-400 mb-4 border-b border-slate-700 pb-2">Vitals</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- BP Split -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-slate-400 text-sm font-bold mb-2">BP Systolic</label>
                                    <input type="number" name="bp_systolic"
                                        class="w-full bg-slate-800 border border-slate-600 rounded-lg px-3 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                        placeholder="120">
                                </div>
                                <div>
                                    <label class="block text-slate-400 text-sm font-bold mb-2">BP Diastolic</label>
                                    <input type="number" name="bp_diastolic"
                                        class="w-full bg-slate-800 border border-slate-600 rounded-lg px-3 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                        placeholder="80">
                                </div>
                            </div>

                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Heart Rate (bpm)</label>
                                <input type="number" name="pulse_rate"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                    placeholder="72">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Blood Sugar (mg/dL)</label>
                                <div class="flex gap-2">
                                    <input type="number" name="blood_sugar_value"
                                        class="w-2/3 bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                        placeholder="100">
                                    <select name="blood_sugar_type"
                                        class="w-1/3 bg-slate-800 border border-slate-600 rounded-lg px-2 py-3 text-white text-xs focus:border-emerald-500 focus:outline-none">
                                        <option value="random">Random</option>
                                        <option value="fasting">Fasting</option>
                                        <option value="post_meal">Post Meal</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Temperature (°C)</label>
                                <input type="number" step="0.1" name="body_temperature"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                    placeholder="36.6">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">SpO2 (%)</label>
                                <input type="number" name="oxygen_saturation"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                    placeholder="98">
                            </div>
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Weight (kg)</label>
                                <input type="number" step="0.1" name="weight"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                    placeholder="70.5">
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="mb-8">
                        <label class="block text-slate-400 text-sm font-bold mb-2">Notes (Optional)</label>
                        <textarea name="notes" rows="3"
                            class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                            placeholder="Nurse observations..."></textarea>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('nurse.dashboard') }}"
                            class="px-6 py-3 bg-slate-700 hover:bg-slate-600 rounded-lg text-white font-semibold transition">Cancel</a>
                        <button type="submit"
                            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-500 rounded-lg text-white font-bold shadow-lg shadow-emerald-500/20 transition transform hover:scale-105">
                            Submit Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-nurse-layout>