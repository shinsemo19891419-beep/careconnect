<x-dynamic-component :component="auth()->user()->role === 'patient' ? 'patient-layout' : (auth()->user()->role === 'nurse' ? 'nurse-layout' : 'app-layout')">
    @push('styles')
        <style>
            /* Specific overrides to match the CareConnect dark theme */
            .profile-container .bg-white {
                background-color: rgba(30, 41, 59, 0.7) !important;
                backdrop-filter: blur(10px) !important;
                border: 1px solid rgba(255, 255, 255, 0.05) !important;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
            }

            .profile-container h2.text-gray-900 {
                color: #f8fafc !important;
                /* text-slate-50 */
            }

            .profile-container p.text-gray-600 {
                color: #94a3b8 !important;
                /* text-slate-400 */
            }

            .profile-container label.text-gray-700 {
                color: #cbd5e1 !important;
                /* text-slate-300 */
            }

            .profile-container input[type="text"],
            .profile-container input[type="email"],
            .profile-container input[type="password"] {
                background-color: rgba(15, 23, 42, 0.6) !important;
                border: 1px solid rgba(148, 163, 184, 0.2) !important;
                color: white !important;
            }

            .profile-container input:focus {
                border-color: #0ea5e9 !important;
                /* sky-500 */
                box-shadow: 0 0 0 1px #0ea5e9 !important;
            }

            .profile-container button.bg-gray-800 {
                background-color: #0284c7 !important;
                /* sky-600 */
                color: white !important;
                border: none !important;
            }

            .profile-container button.bg-gray-800:hover {
                background-color: #0369a1 !important;
                /* sky-700 */
            }

            .profile-container button.bg-white {
                background-color: transparent !important;
                border-color: rgba(255, 255, 255, 0.1) !important;
                color: #cbd5e1 !important;
            }

            .profile-container button.bg-white:hover {
                background-color: rgba(255, 255, 255, 0.05) !important;
                color: white !important;
            }

            /* Modal dark theme inside profile container */
            .profile-container .sm\:bg-white {
                background-color: #0f172a !important;
            }
        </style>
    @endpush

    <div class="py-12 profile-container">
        <h1 class="text-3xl font-bold text-white mb-8 max-w-7xl mx-auto sm:px-6 lg:px-8">Account Settings</h1>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Account Management Suite Notice -->
            <div class="bg-indigo-900/40 border border-indigo-500/30 p-6 mb-6 shadow-xl rounded-2xl backdrop-blur-md">
                <div class="flex items-start">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="h-6 w-6 text-indigo-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-indigo-200 mb-2">Account Management Suite</h3>
                        <p class="text-sm text-indigo-200/80 leading-relaxed">
                            To ensure user autonomy and platform security, CareConnect AI includes a dedicated Account
                            Management Suite. This module allows users to securely update their identity credentials and
                            manage sensitive password resets. The implementation utilizes Bcrypt hashing for data
                            integrity and server-side validation to ensure that all changes meet security complexity
                            requirements and database uniqueness constraints.
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="p-4 sm:p-8 bg-white shadow sm:rounded-[2rem] border border-white/5 transition-all hover:bg-white/10 w-full">
                <div class="w-full">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div
                class="p-4 sm:p-8 bg-white shadow sm:rounded-[2rem] border border-white/5 transition-all hover:bg-white/10 w-full">
                <div class="w-full">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div
                class="p-4 sm:p-8 bg-white shadow sm:rounded-[2rem] border border-white/5 transition-all hover:bg-white/10 w-full">
                <div class="w-full">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>