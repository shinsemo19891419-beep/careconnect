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

            <h1 class="text-3xl font-bold text-white mb-8">Create Patient Profile</h1>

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

            <form method="POST" action="{{ route('patient.profile.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Photo Upload Section -->
                <div class="form-section flex flex-col items-center justify-center text-center">
                    <div
                        class="w-24 h-24 bg-slate-700/50 rounded-xl flex items-center justify-center mb-4 border border-slate-600 border-dashed">
                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <button type="button"
                        class="px-6 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-full text-sm font-medium transition mb-2">
                        Upload Photo
                    </button>
                    <!-- Actual file input hidden or integrated later if backend supports -->
                    <input type="file" name="profile_photo" class="hidden">
                </div>

                <!-- Personal Information -->
                <div class="form-section">
                    <h3 class="section-title">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="label">Patient Full Name</label>
                            <input type="text" name="patient_full_name" class="form-input" required
                                placeholder="e.g. John Doe">
                        </div>
                        <div>
                            <label class="label">Relationship to Patient</label>
                            <select name="relationship_to_patient" class="form-select">
                                <option value="Self">Self</option>
                                <option value="Parent">Parent</option>
                                <option value="Spouse">Spouse</option>
                                <option value="Child">Child</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-input" required>
                        </div>
                        <div>
                            <label class="label">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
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
                            <input type="text" name="address_line" class="form-input" required>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="label">City</label>
                                <input type="text" name="city" class="form-input" required>
                            </div>
                            <div>
                                <label class="label">State</label>
                                <input type="text" name="state" class="form-input" required>
                            </div>
                            <div>
                                <label class="label">Postal Code</label>
                                <input type="text" name="postal_code" class="form-input" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                            <div>
                                <label class="label">Residence Type</label>
                                <select name="residence_type" class="form-select">
                                    <option value="Private Home">Private Home</option>
                                    <option value="Apartment">Apartment</option>
                                    <option value="Assisted Living">Assisted Living</option>
                                    <option value="Nursing Home">Nursing Home</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-6 pb-3">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="parking_available" value="1" class="custom-checkbox">
                                    <span class="text-slate-300 text-sm">Parking Available</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="elevator_access" value="1" class="custom-checkbox">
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
                                placeholder="e.g. Elderly Care, Post-Surgery" required>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="label">Urgency Level</label>
                                <select name="urgency_level" class="form-select" required>
                                    <option value="planning">Planning Ahead</option>
                                    <option value="urgent">Urgent</option>
                                    <option value="immediate">Immediate</option>
                                </select>
                            </div>
                            <div>
                                <label class="label">Planned Start Date</label>
                                <input type="date" name="planned_start_date" class="form-input">
                            </div>
                        </div>
                        <div>
                            <label class="label">Primary Language</label>
                            <input type="text" name="primary_language" class="form-input" required placeholder="e.g. English, Spanish">
                        </div>
                        <div>
                            <label class="label"></label>Current Medications</label>
                            <textarea name="current_medications" rows="2" class="form-textarea"
                                placeholder="List current meds..."></textarea>
                        </div>
                        <div>
                            <label class="label">Allergies</label>
                            <textarea name="allergies" rows="2" class="form-textarea"
                                placeholder="List allergies..."></textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="label">Physician Name</label>
                                <input type="text" name="primary_physician_name" class="form-input">
                            </div>
                            <div>
                                <label class="label">Physician Contact</label>
                                <input type="text" name="primary_physician_contact" class="form-input">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="label">Mobility Level</label>
                                <select name="mobility_level" class="form-select" required>
                                    <option value="independent">Independent</option>
                                    <option value="cane_walker">Cane / Walker</option>
                                    <option value="wheelchair">Wheelchair</option>
                                    <option value="bed_bound">Bed Bound</option>
                                </select>
                            </div>
                            <div>
                                <label class="label">Medication Assistance</label>
                                <select name="medication_assistance_level" class="form-select" required>
                                    <option value="self_managed">Self Managed</option>
                                    <option value="reminders_only">Reminders Only</option>
                                    <option value="assistance_organization">Assistance & Organization</option>
                                    <option value="full_administration">Full Administration</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="label">Medication Details</label>
                            <textarea name="medication_details" rows="2" class="form-textarea"
                                placeholder="Additional details about medication..."></textarea>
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
                                <option value="full_time">Full Time</option>
                                <option value="part_time">Part Time</option>
                                <option value="live_in">Live-in</option>
                                <option value="shift_based">Shift Based</option>
                            </select>
                        </div>
                        <div>
                            <label class="label mb-3">Shift Preferences</label>
                            <div class="flex flex-wrap gap-4">
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="morning"
                                        class="custom-checkbox">
                                    <span class="text-slate-300">Morning</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="afternoon"
                                        class="custom-checkbox">
                                    <span class="text-slate-300">Afternoon</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="night"
                                        class="custom-checkbox">
                                    <span class="text-slate-300">Night</span>
                                </label>
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-slate-800/50 px-4 py-2 rounded-lg border border-slate-700 hover:border-pink-400 transition">
                                    <input type="checkbox" name="shift_preferences[]" value="overnight"
                                        class="custom-checkbox">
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
                                    placeholder="0.00">
                            </div>
                            <div>
                                <label class="label">Max Rate</label>
                                <input type="number" step="0.01" name="budget_max_rate" class="form-input"
                                    placeholder="0.00">
                            </div>
                        </div>
                        <div>
                            <label class="label">Rate Period</label>
                            <select name="budget_rate_period" class="form-select">
                                <option value="hour">Per Hour</option>
                                <option value="day">Per Day</option>
                                <option value="week">Per Week</option>
                                <option value="month">Per Month</option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Nurse Gender Pref</label>
                            <select name="nurse_gender_preference" class="form-select">
                                <option value="no_preference">No Preference</option>
                                <option value="female">Female</option>
                                <option value="male">Male</option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Driver License?</label>
                            <select name="nurse_driver_license_pref" class="form-select">
                                <option value="not_needed">Not Needed</option>
                                <option value="preferred">preferred</option>
                                <option value="required">Required</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Additional Description -->
                <div class="form-section">
                    <h3 class="section-title">Additional Description</h3>
                    <div>
                        <textarea name="description" rows="4" class="form-textarea"
                            placeholder="Describe current situation, specific requirements, etc..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-400 hover:to-purple-500 text-white font-bold rounded-xl shadow-lg shadow-pink-500/20 transition transform hover:scale-105">
                        Create Profile
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-patient-layout>