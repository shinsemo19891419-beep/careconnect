<x-patient-layout>

    @push('styles')
        <style>
            .form-section {
                background-color: rgba(30, 41, 59, 0.5);
                border: 1px solid rgba(148, 163, 184, 0.1);
                border-radius: 1rem;
                padding: 2rem;
                margin-bottom: 2rem;
            }

            .form-input,
            .form-select,
            .form-textarea {
                background-color: rgba(15, 23, 42, 0.6);
                border: 1px solid rgba(148, 163, 184, 0.2);
                color: white;
                border-radius: 0.5rem;
                width: 100%;
                padding: 0.75rem 1rem;
                transition: all 0.2s;
            }

            .form-input:focus,
            .form-select:focus,
            .form-textarea:focus {
                border-color: #f472b6;
                /* Pink-ish accent from screenshot */
                box-shadow: 0 0 0 2px rgba(244, 114, 182, 0.2);
                outline: none;
            }

            .section-title {
                color: #f472b6;
                /* Pink text from screenshot */
                font-size: 1.125rem;
                font-weight: 700;
                margin-bottom: 1.5rem;
                border-bottom: 1px solid rgba(148, 163, 184, 0.1);
                padding-bottom: 0.75rem;
            }

            .label {
                color: #94a3b8;
                font-size: 0.875rem;
                font-weight: 500;
                margin-bottom: 0.5rem;
                display: block;
            }

            /* Custom Checkbox */
            .custom-checkbox {
                appearance: none;
                background-color: rgba(15, 23, 42, 0.6);
                border: 1px solid rgba(148, 163, 184, 0.4);
                border-radius: 0.25rem;
                width: 1.25rem;
                height: 1.25rem;
                display: inline-block;
                position: relative;
                cursor: pointer;
            }

            .custom-checkbox:checked {
                background-color: #f472b6;
                border-color: #f472b6;
            }

            .custom-checkbox:checked::after {
                content: '✓';
                color: white;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                font-size: 0.875rem;
            }
        </style>
    @endpush

    <div class="py-12 bg-[#0f1025] min-h-screen"> <!-- Dark navy bg -->
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <h1 class="text-3xl font-bold text-white mb-8">Edit Patient Profile</h1>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-200">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-bold">Please fix the following errors:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-300 ml-9">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                action="{{ route('patient.profile.update', ['patientProfile' => $patientProfile->id]) }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Photo Upload Section -->
                <div class="form-section flex flex-col items-center justify-center text-center">
                    <div
                        class="w-24 h-24 bg-slate-700/50 rounded-xl flex items-center justify-center mb-4 border border-slate-600 border-dashed overflow-hidden">
                        <!-- If photo exists, show it (logic placeholder) -->
                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <button type="button"
                        class="px-6 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-full text-sm font-medium transition mb-2">
                        Change Photo
                    </button>
                    <input type="file" name="profile_photo" class="hidden">
                </div>

                <!-- Personal Information -->
                <div class="form-section">
                    <h3 class="section-title">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="label">Patient Full Name</label>
                            <input type="text" name="patient_full_name" class="form-input" required
                                value="{{ old('patient_full_name', $patientProfile->patient_full_name) }}">
                        </div>
                        <div>
                            <label class="label">Relationship to Patient</label>
                            <select name="relationship_to_patient" class="form-select">
                                <option value="Self" {{ old('relationship_to_patient', $patientProfile->relationship_to_patient) == 'Self' ? 'selected' : '' }}>Self</option>
                                <option value="Parent" {{ old('relationship_to_patient', $patientProfile->relationship_to_patient) == 'Parent' ? 'selected' : '' }}>Parent
                                </option>
                                <option value="Spouse" {{ old('relationship_to_patient', $patientProfile->relationship_to_patient) == 'Spouse' ? 'selected' : '' }}>Spouse
                                </option>
                                <option value="Child" {{ old('relationship_to_patient', $patientProfile->relationship_to_patient) == 'Child' ? 'selected' : '' }}>Child
                                </option>
                                <option value="Other" {{ old('relationship_to_patient', $patientProfile->relationship_to_patient) == 'Other' ? 'selected' : '' }}>Other
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Date of Birth</label>
                            <!-- Calculated Age handled in model/controller usually, but input is DOB -->
                            <input type="date" name="date_of_birth" class="form-input" required
                                value="{{ old('date_of_birth', $patientProfile->date_of_birth ? \Carbon\Carbon::parse($patientProfile->date_of_birth)->format('Y-m-d') : '') }}">
                        </div>
                        <div>
                            <label class="label">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="male" {{ old('gender', $patientProfile->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $patientProfile->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $patientProfile->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Location & Residence -->
                <div class="form-section">
                    <h3 class="section-title">Location & Residence</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="label">Address Line</label>
                            <input type="text" name="address_line" class="form-input" required
                                value="{{ old('address_line', $patientProfile->address_line) }}">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="label">City</label>
                                <input type="text" name="city" class="form-input" required
                                    value="{{ old('city', $patientProfile->city) }}">
                            </div>
                            <div>
                                <label class="label">State</label>
                                <input type="text" name="state" class="form-input" required
                                    value="{{ old('state', $patientProfile->state) }}">
                            </div>
                            <div>
                                <label class="label">Postal Code</label>
                                <input type="text" name="postal_code" class="form-input" required
                                    value="{{ old('postal_code', $patientProfile->postal_code) }}">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                            <div>
                                <label class="label">Residence Type</label>
                                <select name="residence_type" class="form-select">
                                    <option value="Private Home" {{ old('residence_type', $patientProfile->residence_type) == 'Private Home' ? 'selected' : '' }}>Private
                                        Home</option>
                                    <option value="Apartment" {{ old('residence_type', $patientProfile->residence_type) == 'Apartment' ? 'selected' : '' }}>Apartment
                                    </option>
                                    <option value="Assisted Living" {{ old('residence_type', $patientProfile->residence_type) == 'Assisted Living' ? 'selected' : '' }}>
                                        Assisted Living</option>
                                    <option value="Nursing Home" {{ old('residence_type', $patientProfile->residence_type) == 'Nursing Home' ? 'selected' : '' }}>Nursing
                                        Home</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-6 pb-3">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="parking_available" value="1" class="custom-checkbox" {{ old('parking_available', $patientProfile->parking_available) ? 'checked' : '' }}>
                                    <span class="text-slate-300 text-sm">Parking Available</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="elevator_access" value="1" class="custom-checkbox" {{ old('elevator_access', $patientProfile->elevator_access) ? 'checked' : '' }}>
                                    <span class="text-slate-300 text-sm">Elevator Access</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Medical & Health Details -->
                <div class="form-section">
                    <h3 class="section-title">Medical & Health Details</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="label">Primary Need Category</label>
                            <input type="text" name="primary_need_category" class="form-input"
                                placeholder="e.g. Elderly Care, Post-Surgery" required
                                value="{{ old('primary_need_category', $patientProfile->primary_need_category) }}">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="label">Urgency Level</label>
                                <select name="urgency_level" class="form-select" required>
                                    <option value="planning" {{ old('urgency_level', $patientProfile->urgency_level) == 'planning' ? 'selected' : '' }}>Planning Ahead
                                    </option>
                                    <option value="urgent" {{ old('urgency_level', $patientProfile->urgency_level) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                    <option value="immediate" {{ old('urgency_level', $patientProfile->urgency_level) == 'immediate' ? 'selected' : '' }}>Immediate
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="label">Planned Start Date</label>
                                <input type="date" name="planned_start_date" class="form-input"
                                    value="{{ old('planned_start_date', $patientProfile->planned_start_date ? \Carbon\Carbon::parse($patientProfile->planned_start_date)->format('Y-m-d') : '') }}">
                            </div>
                        </div>
                        <div>
                            <label class="label">Primary Language</label>
                            <input type="text" name="primary_language" class="form-input" required
                                value="{{ old('primary_language', $patientProfile->primary_language) }}">
                        </div>
                        <div>
                            <label class="label">Current Medications</label>
                            <textarea name="current_medications" rows="2" class="form-textarea"
                                placeholder="List current meds...">{{ old('current_medications', $patientProfile->current_medications) }}</textarea>
                        </div>
                        <div>
                            <label class="label">Allergies</label>
                            <textarea name="allergies" rows="2" class="form-textarea"
                                placeholder="List allergies...">{{ old('allergies', $patientProfile->allergies) }}</textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="label">Physician Name</label>
                                <input type="text" name="primary_physician_name" class="form-input"
                                    value="{{ old('primary_physician_name', $patientProfile->primary_physician_name) }}">
                            </div>
                            <div>
                                <label class="label">Physician Contact</label>
                                <input type="text" name="primary_physician_contact" class="form-input"
                                    value="{{ old('primary_physician_contact', $patientProfile->primary_physician_contact) }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="label">Mobility Level</label>
                                <select name="mobility_level" class="form-select" required>
                                    <option value="independent" {{ old('mobility_level', $patientProfile->mobility_level) == 'independent' ? 'selected' : '' }}>Independent
                                    </option>
                                    <option value="cane_walker" {{ old('mobility_level', $patientProfile->mobility_level) == 'cane_walker' ? 'selected' : '' }}>Cane /
                                        Walker</option>
                                    <option value="wheelchair" {{ old('mobility_level', $patientProfile->mobility_level) == 'wheelchair' ? 'selected' : '' }}>Wheelchair
                                    </option>
                                    <option value="bed_bound" {{ old('mobility_level', $patientProfile->mobility_level) == 'bed_bound' ? 'selected' : '' }}>Bed Bound
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="label">Medication Assistance</label>
                                <select name="medication_assistance_level" class="form-select" required>
                                    <option value="self_managed" {{ old('medication_assistance_level', $patientProfile->medication_assistance_level) == 'self_managed' ? 'selected' : '' }}>Self Managed</option>
                                    <option value="reminders_only" {{ old('medication_assistance_level', $patientProfile->medication_assistance_level) == 'reminders_only' ? 'selected' : '' }}>Reminders Only</option>
                                    <option value="assistance_organization" {{ old('medication_assistance_level', $patientProfile->medication_assistance_level) == 'assistance_organization' ? 'selected' : '' }}>Assistance & Organization</option>
                                    <option value="full_administration" {{ old('medication_assistance_level', $patientProfile->medication_assistance_level) == 'full_administration' ? 'selected' : '' }}>Full Administration</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="label">Medication Details</label>
                            <textarea name="medication_details" rows="2" class="form-textarea"
                                placeholder="Additional details about medication...">{{ old('medication_details', $patientProfile->medication_details) }}</textarea>
                        </div>

                    </div>
                </div>

                <!-- Service Requirements -->
                <div class="form-section">
                    <h3 class="section-title">Service Requirements</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="label">Service Type</label>
                            <select name="service_type" class="form-select" required>
                                <option value="full_time" {{ old('service_type', $patientProfile->service_type) == 'full_time' ? 'selected' : '' }}>Full Time</option>
                                <option value="part_time" {{ old('service_type', $patientProfile->service_type) == 'part_time' ? 'selected' : '' }}>Part Time</option>
                                <option value="live_in" {{ old('service_type', $patientProfile->service_type) == 'live_in' ? 'selected' : '' }}>Live-in</option>
                                <option value="shift_based" {{ old('service_type', $patientProfile->service_type) == 'shift_based' ? 'selected' : '' }}>Shift Based
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="label mb-3">Shift Preferences</label>
                            <div class="flex flex-wrap gap-4">
                                @php
                                    $selectedShifts = old('shift_preferences', $patientProfile->shift_preferences ?? []);
                                @endphp
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="morning"
                                        class="custom-checkbox" {{ in_array('morning', $selectedShifts) ? 'checked' : '' }}>
                                    <span class="text-slate-300">Morning</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="afternoon"
                                        class="custom-checkbox" {{ in_array('afternoon', $selectedShifts) ? 'checked' : '' }}>
                                    <span class="text-slate-300">Afternoon</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="night"
                                        class="custom-checkbox" {{ in_array('night', $selectedShifts) ? 'checked' : '' }}>
                                    <span class="text-slate-300">Night</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="overnight"
                                        class="custom-checkbox" {{ in_array('overnight', $selectedShifts) ? 'checked' : '' }}>
                                    <span class="text-slate-300">Overnight</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Budget & Preferences -->
                <div class="form-section">
                    <h3 class="section-title">Budget & Preferences</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="label">Min Rate</label>
                                <input type="number" step="0.01" name="budget_min_rate" class="form-input"
                                    placeholder="0.00"
                                    value="{{ old('budget_min_rate', $patientProfile->budget_min_rate) }}">
                            </div>
                            <div>
                                <label class="label">Max Rate</label>
                                <input type="number" step="0.01" name="budget_max_rate" class="form-input"
                                    placeholder="0.00"
                                    value="{{ old('budget_max_rate', $patientProfile->budget_max_rate) }}">
                            </div>
                        </div>
                        <div>
                            <label class="label">Rate Period</label>
                            <select name="budget_rate_period" class="form-select">
                                <option value="hour" {{ old('budget_rate_period', $patientProfile->budget_rate_period) == 'hour' ? 'selected' : '' }}>Per Hour</option>
                                <option value="day" {{ old('budget_rate_period', $patientProfile->budget_rate_period) == 'day' ? 'selected' : '' }}>Per Day</option>
                                <option value="week" {{ old('budget_rate_period', $patientProfile->budget_rate_period) == 'week' ? 'selected' : '' }}>Per Week</option>
                                <option value="month" {{ old('budget_rate_period', $patientProfile->budget_rate_period) == 'month' ? 'selected' : '' }}>Per Month
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Nurse Gender Pref</label>
                            <select name="nurse_gender_preference" class="form-select">
                                <option value="no_preference" {{ old('nurse_gender_preference', $patientProfile->nurse_gender_preference) == 'no_preference' ? 'selected' : '' }}>No
                                    Preference</option>
                                <option value="female" {{ old('nurse_gender_preference', $patientProfile->nurse_gender_preference) == 'female' ? 'selected' : '' }}>Female
                                </option>
                                <option value="male" {{ old('nurse_gender_preference', $patientProfile->nurse_gender_preference) == 'male' ? 'selected' : '' }}>Male</option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Driver License?</label>
                            <select name="nurse_driver_license_pref" class="form-select">
                                <option value="not_needed" {{ old('nurse_driver_license_pref', $patientProfile->nurse_driver_license_pref) == 'not_needed' ? 'selected' : '' }}>Not
                                    Needed</option>
                                <option value="preferred" {{ old('nurse_driver_license_pref', $patientProfile->nurse_driver_license_pref) == 'preferred' ? 'selected' : '' }}>
                                    preferred</option>
                                <option value="required" {{ old('nurse_driver_license_pref', $patientProfile->nurse_driver_license_pref) == 'required' ? 'selected' : '' }}>
                                    Required</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Additional Description -->
                <div class="form-section">
                    <h3 class="section-title">Additional Description</h3>
                    <div>
                        <textarea name="description" rows="4" class="form-textarea"
                            placeholder="Describe current situation, specific requirements, etc...">{{ old('description', $patientProfile->description) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-400 hover:to-purple-500 text-white font-bold rounded-xl shadow-lg shadow-pink-500/20 transition transform hover:scale-105">
                        Update Profile
                    </button>
                </div>

            </form>

            <!-- Dangerous Zone: Delete Profile -->
            <div class="mt-12 pt-8 border-t border-red-900/30">
                <div
                    class="bg-red-900/10 border border-red-900/30 rounded-xl p-6 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-red-500">Delete Profile</h3>
                        <p class="text-slate-400 mt-1">Once you delete your profile, all of your data will be
                            permanently removed. This action cannot be undone.</p>
                    </div>
                    <form method="POST"
                        action="{{ route('patient.profile.destroy', ['patientProfile' => $patientProfile->id]) }}"
                        onsubmit="return confirm('Are you sure you want to delete your profile? This action is irreversible.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-6 py-2 bg-red-600 hover:bg-red-500 text-white font-semibold rounded-lg transition shadow-lg shadow-red-600/20">
                            Delete Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-patient-layout>