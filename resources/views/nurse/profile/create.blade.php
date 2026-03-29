<x-nurse-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-white mb-8">Complete Your Nurse Profile</h1>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-200">
                    <ul class="list-disc list-inside text-sm text-red-300 ml-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('nurse.profile.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- 1. Basic Information -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 mb-8">
                    <h3 class="text-xl font-bold text-primary-400 mb-6 border-b border-slate-700 pb-2">Basic Information
                    </h3>

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Full Name *</label>
                            <input type="text" name="full_name"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none placeholder-slate-600"
                                placeholder="e.g. Sarah Wilson" value="{{ old('full_name') }}" required>
                        </div>

                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Phone Number *</label>
                            <input type="tel" name="phone_number"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none placeholder-slate-600"
                                placeholder="e.g. +1 (555) 123-4567" value="{{ old('phone_number') }}" required>
                        </div>

                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Profile Picture</label>
                            <input type="file" name="profile_picture" accept="image/*"
                                class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-500/10 file:text-primary-500 hover:file:bg-primary-500/20">
                            <p class="text-xs text-slate-500 mt-2">Upload a professional photo (JPG, PNG, max 2MB)</p>
                        </div>

                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Profile Headline</label>
                            <input type="text" name="profile_headline"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none placeholder-slate-600"
                                placeholder="e.g. Certified Critical Care Nurse with 5 Years Experience"
                                value="{{ old('profile_headline') }}">
                        </div>

                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Written Bio</label>
                            <textarea name="written_bio" rows="4"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none placeholder-slate-600"
                                placeholder="Describe your experience, approach to care, and personality...">{{ old('written_bio') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Video Introduction URL
                                (Optional)</label>
                            <input type="url" name="video_introduction_url"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none placeholder-slate-600"
                                placeholder="https://youtube.com/..." value="{{ old('video_introduction_url') }}">
                        </div>
                    </div>
                </div>

                <!-- 2. Location & Travel -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 mb-8">
                    <h3 class="text-xl font-bold text-primary-400 mb-6 border-b border-slate-700 pb-2">Location & Travel
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div class="md:col-span-2">
                            <label class="block text-slate-400 text-sm font-bold mb-2">Address Line</label>
                            <input type="text" name="address_line"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none"
                                value="{{ old('address_line') }}" required>
                        </div>
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">City</label>
                            <input type="text" name="city"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none"
                                value="{{ old('city') }}" required>
                        </div>
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">State</label>
                            <input type="text" name="state"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none"
                                value="{{ old('state') }}" required>
                        </div>
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Postal Code</label>
                            <input type="text" name="postal_code"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none"
                                value="{{ old('postal_code') }}" required>
                        </div>
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Max Travel Distance (km)</label>
                            <input type="number" name="max_travel_distance"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none"
                                placeholder="e.g. 50" value="{{ old('max_travel_distance') }}">
                        </div>
                    </div>
                </div>

                <!-- 3. Professional Details -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 mb-8">
                    <h3 class="text-xl font-bold text-primary-400 mb-6 border-b border-slate-700 pb-2">Professional
                        Details</h3>

                    <div class="mb-6">
                        <label class="block text-slate-400 text-sm font-bold mb-2">Specializations</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="specializations[]" value="Elderly Care"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Elderly Care</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="specializations[]" value="Post-Surgery"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Post-Surgery</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="specializations[]" value="Pediatrics"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Pediatrics</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="specializations[]" value="Critical Care"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Critical Care</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="specializations[]" value="Disability Support"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Disability Support</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-slate-400 text-sm font-bold mb-2">Skills</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="skills_checklist[]" value="Wound Care"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Wound Care</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="skills_checklist[]" value="IV Therapy"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>IV Therapy</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="skills_checklist[]" value="Medication Administration"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Medication Admin</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="skills_checklist[]" value="Diabetes Management"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Diabetes Mgmt</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-slate-400 text-sm font-bold mb-2">Languages Spoken</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="languages[]" value="English"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>English</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="languages[]" value="Spanish"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Spanish</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="languages[]" value="French"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>French</span>
                            </label>
                            <label class="flex items-center space-x-2 text-slate-300">
                                <input type="checkbox" name="languages[]" value="Sign Language"
                                    class="rounded border-slate-600 bg-slate-700 text-primary-500">
                                <span>Sign Language</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 4. Availability -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 mb-8">
                    <h3 class="text-xl font-bold text-primary-400 mb-6 border-b border-slate-700 pb-2">Availability</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Start Availability</label>
                            <select name="availability_start_type"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none">
                                <option value="immediately">Immediately</option>
                                <option value="2_weeks_notice">2 Weeks Notice</option>
                                <option value="custom">Custom Date</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Custom Start Date</label>
                            <input type="date" name="custom_start_date"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- 5. Rates -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 mb-8">
                    <h3 class="text-xl font-bold text-primary-400 mb-6 border-b border-slate-700 pb-2">Rates (USD)</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Hourly Rate (Min)</label>
                            <input type="number" step="0.01" name="base_rate_hourly_min"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Hourly Rate (Max)</label>
                            <input type="number" step="0.01" name="base_rate_hourly_max"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Daily Rate (Min)</label>
                            <input type="number" step="0.01" name="base_rate_daily_min"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-slate-400 text-sm font-bold mb-2">Daily Rate (Max)</label>
                            <input type="number" step="0.01" name="base_rate_daily_max"
                                class="w-full bg-slate-800 border border-slate-600 rounded-lg px-4 py-3 text-white focus:border-primary-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- 6. Uploads -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 mb-8">
                    <h3 class="text-xl font-bold text-primary-400 mb-6 border-b border-slate-700 pb-2">Credentials</h3>

                    <div class="mb-4">
                        <label class="block text-slate-400 text-sm font-bold mb-2">Upload Certificates /
                            Licenses</label>
                        <input type="file" name="certificates[]" multiple
                            class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-500/10 file:text-primary-500 hover:file:bg-primary-500/20">
                        <p class="text-xs text-slate-500 mt-2">You can upload multiple files (PDF, JPG, PNG)</p>
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-primary-500 to-secondary-600 hover:from-primary-400 hover:to-secondary-500 rounded-lg text-white font-bold shadow-lg shadow-primary-500/20 transition transform hover:scale-105">
                        Create Profile
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-nurse-layout>