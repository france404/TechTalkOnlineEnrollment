{{-- Shared user account form fields (used by create + edit) --}}
<fieldset>
    <legend class="tech-label text-mint">Personal Information</legend>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <x-ui.input label="First Name" name="first_name" required :value="$user?->first_name" placeholder="Juan" />
        <x-ui.input label="Last Name" name="last_name" required :value="$user?->last_name" placeholder="Dela Cruz" />
        <x-ui.input label="Middle Name (optional)" name="middle_name" :value="$user?->middle_name" placeholder="Reyes" />
        <x-ui.input label="Suffix (optional)" name="suffix" :value="$user?->suffix" placeholder="Jr." />
    </div>
</fieldset>

<fieldset class="mt-8">
    <legend class="tech-label text-mint">Contact & Access</legend>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <x-ui.input label="Email Address" name="email" type="email" required :value="$user?->email" placeholder="juan@example.com" autocomplete="email" />
        <x-ui.input label="Contact Number (optional)" name="contact_number" :value="$user?->contact_number" placeholder="0917 123 4567" />
        <x-ui.select label="Role" name="role" required :value="$user?->role ?? 'applicant'" :options="[
            'applicant' => 'Applicant',
            'admin' => 'Admin',
        ]" />
        <x-ui.select label="Status" name="status" required :value="$user?->status ?? 'active'" :options="[
            'active' => 'Active',
            'inactive' => 'Inactive',
        ]" />
        @isset($user)
            <x-ui.password label="New Password (leave blank to keep current)" name="password" autocomplete="new-password" hint="Minimum 8 characters." class="sm:col-span-2" />
        @else
            <x-ui.password label="Password" name="password" required autocomplete="new-password" hint="Minimum 8 characters." class="sm:col-span-2" />
        @endisset
        <x-ui.password label="Confirm Password" name="password_confirmation" required autocomplete="new-password" class="sm:col-span-2" />
    </div>
</fieldset>

@if (isset($user) && auth()->id() === $user->id)
    <p class="mt-6 rounded-xl border border-amber-500/30 bg-amber-500/10 px-5 py-4 text-xs leading-relaxed text-amber-400">
        This is your own account — you cannot deactivate it or remove your admin role while logged in.
    </p>
@endif
