<x-layouts.portal :pageTitle="'Enrollment — Personal Information'">
    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            @include('applicant.enrollment._wizard-nav')

            <form method="POST" action="{{ route('applicant.enrollment.save', ['step' => 1]) }}"
                  class="px-6 py-8 sm:px-8">
                @csrf

                <p class="flex items-start gap-3 rounded-xl border border-cyan-glow/25 bg-cyan-glow/5 px-4 py-3.5 text-xs leading-relaxed text-mist">
                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-cyan-glow" />
                    Complete your personal information exactly as it appears on your valid ID. This will be used for your certificate and training records.
                </p>

                {{-- Name --}}
                <fieldset class="mt-8">
                    <legend class="tech-label text-mint">Full Name</legend>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <x-ui.input label="First Name" name="first_name" required
                                    :value="$wizard['first_name'] ?? auth()->user()->first_name"
                                    placeholder="Juan" autocomplete="given-name" filter="letters" />
                        <x-ui.input label="Middle Name" name="middle_name"
                                    :value="$wizard['middle_name'] ?? auth()->user()->middle_name"
                                    placeholder="Reyes" autocomplete="additional-name" filter="letters"
                                    hint="Leave blank if none. Letters only — no numbers." />
                        <x-ui.input label="Last Name" name="last_name" required
                                    :value="$wizard['last_name'] ?? auth()->user()->last_name"
                                    placeholder="Dela Cruz" autocomplete="family-name" filter="letters" />
                        <x-ui.input label="Suffix" name="suffix"
                                    :value="$wizard['suffix'] ?? auth()->user()->suffix"
                                    placeholder="Jr., Sr., III" autocomplete="honorific-suffix" hint="Leave blank if none." />
                    </div>
                </fieldset>

                {{-- Demographics --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Personal Details</legend>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <x-ui.input label="Date of Birth" name="date_of_birth" type="date" required
                                    :value="$wizard['date_of_birth'] ?? auth()->user()->profile?->date_of_birth?->format('Y-m-d')"
                                    hint="Must be at least 15 years old." />
                        <x-ui.select label="Gender" name="gender" required placeholder="Select gender"
                                     :value="$wizard['gender'] ?? auth()->user()->profile?->gender"
                                     :options="['male' => 'Male', 'female' => 'Female', 'other' => 'Other', 'prefer_not_to_say' => 'Prefer not to say']" />
                        <x-ui.select label="Civil Status" name="civil_status" required placeholder="Select status"
                                     :value="$wizard['civil_status'] ?? auth()->user()->profile?->civil_status"
                                     :options="['single' => 'Single', 'married' => 'Married', 'annulled' => 'Annulled', 'separated' => 'Separated', 'widowed' => 'Widowed']" />
                    </div>
                </fieldset>

                {{-- Contact --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Contact Information</legend>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <x-ui.input label="Complete Address" name="complete_address" required
                                    :value="$wizard['complete_address'] ?? auth()->user()->profile?->complete_address"
                                    placeholder="House no., street, barangay, city, province" autocomplete="street-address" />
                        <x-ui.select label="Region" name="region" required placeholder="Select region"
                                     :value="$wizard['region'] ?? auth()->user()->profile?->region"
                                     :options="\App\Models\ApplicantProfile::REGIONS" />
                        <x-ui.input label="Contact Number" name="contact_number" required
                                    :value="$wizard['contact_number'] ?? auth()->user()->contact_number"
                                    placeholder="09XXXXXXXXX" autocomplete="tel"
                                    filter="digits" maxlength="11"
                                    hint="Numbers only — 11-digit mobile number (09XXXXXXXXX)." />
                        <x-ui.input label="Email Address" name="email" type="email" required
                                    :value="$wizard['email'] ?? auth()->user()->email"
                                    placeholder="you@example.com" autocomplete="email" />
                    </div>
                </fieldset>

                {{-- Emergency contact --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Emergency Contact</legend>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <x-ui.input label="Emergency Contact Person" name="emergency_contact_person" required
                                    :value="$wizard['emergency_contact_person'] ?? auth()->user()->profile?->emergency_contact_person"
                                    placeholder="Parent, guardian, or relative's full name" filter="letters" />
                        <x-ui.input label="Emergency Contact Number" name="emergency_contact_number" required
                                    :value="$wizard['emergency_contact_number'] ?? auth()->user()->profile?->emergency_contact_number"
                                    placeholder="09XXXXXXXXX" filter="digits" maxlength="11"
                                    hint="Numbers only — 11-digit mobile number (09XXXXXXXXX)." />
                    </div>
                </fieldset>

                {{-- Actions --}}
                <div class="mt-10 flex items-center justify-between border-t border-tech-border pt-7">
                    <p class="text-xs text-mist">Fields marked with <span class="text-mint">*</span> are required.</p>
                    <button type="submit" class="btn-primary">
                        CONTINUE TO TRAINING INFO
                        <x-icon name="arrow-right" class="h-4.5 w-4.5" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.portal>
