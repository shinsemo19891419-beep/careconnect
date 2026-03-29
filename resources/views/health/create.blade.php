<x-patient-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-white mb-8">Log Health Data</h1>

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
                <form method="POST" action="{{ route('patient.health.store', $patientProfile) }}">
                    @csrf

                    <!-- Vitals Section -->
                    <div class="mb-8">
                        <h3
                            class="text-xl font-bold text-pink-400 mb-4 border-b border-slate-700 pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            Core Vitals
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- BP Split -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-slate-400 text-sm font-bold mb-2">BP Systolic</label>
                                    <input type="number" name="bp_systolic"
                                        class="w-full bg-slate-800 border border-slate-600 rounded-lg px-3 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                                        placeholder="120" value="{{ old('bp_systolic') }}">
                                </div>
                                <div>
                                    <label class="block text-slate-400 text-sm font-bold mb-2">BP Diastolic</label>
                                    <input type="number" name="bp_diastolic"
                                        class="w-full bg-slate-800 border border-slate-600 rounded-lg px-3 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                                        placeholder="80" value="{{ old('bp_diastolic') }}">
                                </div>
                            </div>

                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Heart Rate (bpm)</label>
                                <input type="number" name="pulse_rate"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                                    placeholder="72" value="{{ old('pulse_rate') }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Blood Sugar (mg/dL)</label>
                                <div class="flex gap-2">
                                    <input type="number" name="blood_sugar_value"
                                        class="w-2/3 bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                                        placeholder="100" value="{{ old('blood_sugar_value') }}">
                                    <select name="blood_sugar_type"
                                        class="w-1/3 bg-slate-800 border border-slate-600 rounded-lg px-2 py-3 text-white text-xs focus:border-pink-500 focus:outline-none">
                                        <option value="random" {{ old('blood_sugar_type') == 'random' ? 'selected' : '' }}>Random</option>
                                        <option value="fasting" {{ old('blood_sugar_type') == 'fasting' ? 'selected' : '' }}>Fasting</option>
                                        <option value="post_meal" {{ old('blood_sugar_type') == 'post_meal' ? 'selected' : '' }}>Post Meal</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Temperature (°C)</label>
                                <input type="number" step="0.1" name="body_temperature"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                                    placeholder="36.6" value="{{ old('body_temperature') }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">SpO2 (%)</label>
                                <input type="number" name="oxygen_saturation"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                                    placeholder="98" value="{{ old('oxygen_saturation') }}">
                            </div>
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Weight (kg)</label>
                                <input type="number" step="0.1" name="weight"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                                    placeholder="70.5" value="{{ old('weight') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Clinical Assessments Section -->
                    <div class="mb-8">
                        <h3
                            class="text-xl font-bold text-cyan-400 mb-4 border-b border-slate-700 pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Clinical Assessments
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Respiratory Rate
                                    (br/min)</label>
                                <input type="number" name="respiratory_rate"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-cyan-500 focus:outline-none placeholder-slate-600"
                                    placeholder="16" value="{{ old('respiratory_rate') }}">
                                <p class="text-slate-500 text-xs mt-1">Normal: 12-20 breaths/min</p>
                            </div>

                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Pain Level (0-10)</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" name="pain_level" id="pain-slider" min="0" max="10"
                                        value="{{ old('pain_level', 0) }}"
                                        class="flex-1 h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-cyan-500"
                                        oninput="document.getElementById('pain-value').textContent = this.value; document.getElementById('pain-value').className = 'text-lg font-bold min-w-[2rem] text-center ' + (this.value >= 8 ? 'text-red-400' : this.value >= 5 ? 'text-orange-400' : this.value >= 1 ? 'text-yellow-400' : 'text-green-400');">
                                    <span id="pain-value"
                                        class="text-lg font-bold min-w-[2rem] text-center text-green-400">{{ old('pain_level', 0) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Pain Location</label>
                                <input type="text" name="pain_location"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-cyan-500 focus:outline-none placeholder-slate-600"
                                    placeholder="e.g. Lower back, Chest, Abdomen" value="{{ old('pain_location') }}">
                            </div>
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Mobility Status</label>
                                <select name="mobility_status"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-cyan-500 focus:outline-none">
                                    <option value="">-- Select --</option>
                                    <option value="independent" {{ old('mobility_status') == 'independent' ? 'selected' : '' }}>🟢 Independent</option>
                                    <option value="assisted" {{ old('mobility_status') == 'assisted' ? 'selected' : '' }}>
                                        🟡 Assisted</option>
                                    <option value="limited" {{ old('mobility_status') == 'limited' ? 'selected' : '' }}>🟠
                                        Limited</option>
                                    <option value="immobile" {{ old('mobility_status') == 'immobile' ? 'selected' : '' }}>
                                        🔴 Immobile</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Distance Walked
                                    (meters)</label>
                                <input type="number" name="mobility_distance"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-cyan-500 focus:outline-none placeholder-slate-600"
                                    placeholder="500" value="{{ old('mobility_distance') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Daily Wellness Section -->
                    <div class="mb-8">
                        <h3
                            class="text-xl font-bold text-emerald-400 mb-4 border-b border-slate-700 pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            Daily Wellness
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Sleep Duration
                                    (hours)</label>
                                <input type="number" step="0.5" name="sleep_hours"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                    placeholder="7.5" value="{{ old('sleep_hours') }}">
                            </div>
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Sleep Quality</label>
                                <select name="sleep_quality"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none">
                                    <option value="">-- Select --</option>
                                    <option value="excellent" {{ old('sleep_quality') == 'excellent' ? 'selected' : '' }}>
                                        ⭐ Excellent</option>
                                    <option value="good" {{ old('sleep_quality') == 'good' ? 'selected' : '' }}>👍 Good
                                    </option>
                                    <option value="fair" {{ old('sleep_quality') == 'fair' ? 'selected' : '' }}>😐 Fair
                                    </option>
                                    <option value="poor" {{ old('sleep_quality') == 'poor' ? 'selected' : '' }}>😴 Poor
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Calorie Intake (kcal)</label>
                                <input type="number" name="nutrition_calories"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                    placeholder="1800" value="{{ old('nutrition_calories') }}">
                            </div>
                            <div>
                                <label class="block text-slate-400 text-sm font-bold mb-2">Hydration (Liters)</label>
                                <input type="number" step="0.1" name="nutrition_hydration"
                                    class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-emerald-500 focus:outline-none placeholder-slate-600"
                                    placeholder="2.0" value="{{ old('nutrition_hydration') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="mb-8">
                        <label class="block text-slate-400 text-sm font-bold mb-2">Notes (Optional)</label>
                        <textarea name="notes" rows="3"
                            class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-pink-500 focus:outline-none placeholder-slate-600"
                            placeholder="Any symptoms or observations...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('patient.health.index', $patientProfile) }}"
                            class="px-6 py-3 bg-slate-700 hover:bg-slate-600 rounded-lg text-white font-semibold transition">Cancel</a>
                        <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-400 hover:to-purple-500 rounded-lg text-white font-bold shadow-lg shadow-pink-500/20 transition transform hover:scale-105">
                            Log Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-patient-layout>