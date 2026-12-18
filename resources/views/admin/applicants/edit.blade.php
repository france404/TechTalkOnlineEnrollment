<x-layouts.admin :pageTitle="'Edit Applicant'">
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('admin.applicants.update', $applicant) }}" class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="tech-label text-cyan-glow">Edit Applicant Record</p>
                    <h2 class="mt-2 break-words font-display text-xl font-bold uppercase text-starlight">{{ $applicant->full_name }}</h2>
                </div>
                <a href="{{ route('admin.applicants.show', $applicant) }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    BACK
                </a>
            </div>

            <fieldset class="mt-8">
                <legend class="tech-label text-mint">Account</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-ui.input label="First Name" name="first_name" required :value="$applicant->first_name" />
                    <x-ui.input label="Middle Name" name="middle_name" :value="$applicant->middle_name" />
                    <x-ui.input label="Last Name" name="last_name" required :value="$applicant->last_name" />
                    <x-ui.input label="Suffix" name="suffix" :value="$applicant->suffix" />
                    <x-ui.input label="Email Address" name="email" type="email" required :value="$applicant->email" />
                    <x-ui.input label="Contact Number" name="contact_number" :value="$applicant->contact_number" />
                    <x-ui.select label="Account Status" name="status" required
                                 :value="$applicant->status"
                                 :options="['active' => 'Active', 'inactive' => 'Inactive']" />
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="tech-label text-mint">Profile</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-ui.textarea label="Complete Address" name="complete_address" :value="$applicant->profile?->complete_address" class="sm:col-span-2" />
                    <x-ui.select label="Region" name="region" placeholder="Select region"
                                 :value="$applicant->profile?->region"
                                 :options="\App\Models\ApplicantProfile::REGIONS" />
                    <x-ui.input label="Occupation" name="occupation" :value="$applicant->profile?->occupation" />
                </div>
            </fieldset>

            <div class="mt-8 flex items-center justify-end border-t border-tech-border pt-7">
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4.5 w-4.5" />
                    SAVE CHANGES
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
