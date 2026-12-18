<x-layouts.admin :pageTitle="'Website Settings — '.$sectionTitle">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="{{ $activeSection }}" />

        {{-- Section Header --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="tech-label text-cyan-glow">Website Settings</p>
                    <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">{{ $sectionTitle }}</h2>
                    <p class="mt-2 text-xs text-mist">Changes saved here apply to the public website, applicant portal, and emails.</p>
                </div>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE SETTINGS
                </button>
            </div>
        </section>

        @if ($activeSection === 'home')
        {{-- Branding, Hero & Promo --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <fieldset>
                <legend class="tech-label text-mint">Branding</legend>
                <div class="mt-5 grid gap-5">
                    <x-ui.input label="Site Tagline" name="site_tagline" :value="$values['site_tagline']" hint="Shown next to the TechTalk logo in the browser title area." />
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="tech-label text-mint">Homepage Hero</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-3">
                    <x-ui.input label="Hero Title — Line 1" name="hero_title_line_1" :value="$values['hero_title_line_1']" />
                    <x-ui.input label="Hero Title — Line 2" name="hero_title_line_2" :value="$values['hero_title_line_2']" />
                    <x-ui.input label="Hero Title — Line 3" name="hero_title_line_3" :value="$values['hero_title_line_3']" />
                    <x-ui.input label="Hero Subtitle" name="hero_subtitle" :value="$values['hero_subtitle']" class="sm:col-span-3" />
                    <x-ui.textarea label="Hero Description" name="hero_description" :value="$values['hero_description']" rows="3" class="sm:col-span-3" />
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="tech-label text-mint">Promo Panel</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-ui.input label="Promo Headline" name="promo_headline" :value="$values['promo_headline']" class="sm:col-span-2" />
                    <x-ui.input label="Promo Subheadline" name="promo_subheadline" :value="$values['promo_subheadline']" class="sm:col-span-2" />
                    <x-ui.input label="Training Days" name="promo_training_days" :value="$values['promo_training_days']" placeholder="5 Days" />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input label="Early Bird Label" name="promo_early_bird_label" :value="$values['promo_early_bird_label']" placeholder="Early Bird Rate" />
                        <x-ui.input label="Regular Label" name="promo_regular_label" :value="$values['promo_regular_label']" placeholder="Regular Rate" />
                    </div>
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="tech-label text-mint">Slots Note</legend>
                <div class="mt-5">
                    <x-ui.input label="Slots Note" name="slots_note" :value="$values['slots_note']" hint="Short note displayed beside slot counters (e.g. limited slots warning)." />
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="tech-label text-mint">Login Panel</legend>
                <div class="mt-5">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
                        <input type="hidden" name="show_login_panel" value="0" />
                        <input type="checkbox" name="show_login_panel" value="1" @checked(old('show_login_panel', $values['show_login_panel']))
                               class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
                        <span>
                            <span class="block text-sm font-semibold text-starlight">Show login panel on the homepage hero</span>
                            <span class="mt-0.5 block text-xs text-mist">Turn off to hide the quick-login card from the landing page.</span>
                        </span>
                    </label>
                </div>
            </fieldset>
        </section>

        {{-- Lead Instructor --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <fieldset>
                <legend class="tech-label text-mint">Lead Instructor</legend>
                <p class="mt-3 text-xs text-mist">Shown on the homepage instructor section. Upload a square profile photo when available.</p>

                <div class="mt-5 grid gap-5 lg:grid-cols-12">
                    <div class="lg:col-span-3">
                        <p class="mb-1.5 text-[11px] uppercase tracking-wide text-mist">Profile photo</p>
                        <div class="flex size-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-mint/40 bg-mint/10">
                            @if ($instructorPhotoUrl)
                                <img src="{{ $instructorPhotoUrl }}" alt="" class="!size-full object-cover" />
                            @else
                                <x-icon name="user-check" class="h-8 w-8 text-mint" />
                            @endif
                        </div>
                        <label for="instructor_photo" class="mt-3 mb-1.5 block text-[11px] uppercase tracking-wide text-mist">
                            {{ $instructorPhotoUrl ? 'Replace photo' : 'Upload photo' }}
                        </label>
                        <input
                            id="instructor_photo"
                            type="file"
                            name="instructor_photo"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-input !px-3 !py-2 !text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-glow/15 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-cyan-glow @error('instructor_photo') border-red-500/60 @enderror"
                        />
                        <p class="mt-1.5 text-xs text-mist/70">JPG, PNG, or WEBP up to 2 MB.@if ($instructorPhotoUrl) Leave blank to keep the current photo.@endif</p>
                        @error('instructor_photo')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                        @if ($instructorPhotoUrl)
                            <label class="mt-3 flex cursor-pointer items-center gap-2 text-xs text-mist">
                                <input type="checkbox" name="remove_instructor_photo" value="1" class="h-4 w-4 appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
                                Remove current photo
                            </label>
                        @endif
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:col-span-9">
                        <x-ui.input label="Role Label" name="instructor_label" :value="$values['instructor_label']" placeholder="Lead Instructor" />
                        <x-ui.input label="Instructor Name" name="instructor_name" :value="$values['instructor_name']" placeholder="Professional Repair Specialist" />
                        <x-ui.textarea label="Card Bio" name="instructor_bio" :value="$values['instructor_bio']" rows="4" class="sm:col-span-2" />
                        <x-ui.input label="Section Label" name="instructor_section_label" :value="$values['instructor_section_label']" placeholder="Instructor Information" />
                        <div class="grid gap-5 sm:grid-cols-2 sm:col-span-2">
                            <x-ui.input label="Headline" name="instructor_headline" :value="$values['instructor_headline']" placeholder="Learn From a" />
                            <x-ui.input label="Headline Accent" name="instructor_headline_accent" :value="$values['instructor_headline_accent']" placeholder="Working Expert" />
                        </div>
                        <x-ui.textarea label="Section Description" name="instructor_description" :value="$values['instructor_description']" rows="4" class="sm:col-span-2" />
                        <x-ui.textarea label="Highlights" name="instructor_points" :value="$values['instructor_points']" rows="5" class="sm:col-span-2" />
                        <p class="text-xs text-mist/70 sm:col-span-2">Enter one highlight per line. These appear under the instructor description.</p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end border-t border-tech-border pt-5">
                    <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                        <x-icon name="save" class="h-4 w-4" />
                        SAVE
                    </button>
                </div>
            </fieldset>
        </section>

        {{-- Sponsors --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <fieldset>
                <legend class="tech-label text-mint">Sponsored By</legend>
                <p class="mt-3 text-xs text-mist">Shown in the public footer. Each sponsor needs a name and a logo image.</p>
                <input type="hidden" name="sponsors_present" value="1" />

                <div
                    x-data="{
                        nextIndex: {{ count($sponsorRows) }},
                        rows: [],
                        add() {
                            this.rows.push({ index: this.nextIndex++, removed: false });
                        },
                    }"
                    class="mt-5"
                >
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <p class="text-sm font-medium text-mist">Sponsor logos</p>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="add()" class="btn-outline !px-4 !py-2 !text-xs">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                ADD SPONSOR
                            </button>
                            <button type="submit" class="btn-primary !px-4 !py-2 !text-xs">
                                <x-icon name="save" class="h-3.5 w-3.5" />
                                SAVE
                            </button>
                        </div>
                    </div>

                    @foreach ($sponsorRows as $index => $row)
                        <div x-data="{ removed: false }" class="mt-3 rounded-xl border border-tech-border bg-void/50 px-6 py-4">
                            <div x-show="!removed" class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden">
                                    @if ($row['logo_url'])
                                        <img src="{{ $row['logo_url'] }}" alt="" class="h-full w-full object-contain" />
                                    @else
                                        <x-icon name="image" class="h-5 w-5 text-mist" />
                                    @endif
                                </div>
                                <div class="grid min-w-0 flex-1 gap-4 sm:grid-cols-2">
                                    <div class="min-w-0 pl-4">
                                        <label for="sponsor-name-{{ $index }}" class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Name</label>
                                        @if ($row['id'])
                                            <input type="hidden" name="sponsors[{{ $index }}][id]" value="{{ $row['id'] }}" :disabled="removed" />
                                        @endif
                                        <input
                                            id="sponsor-name-{{ $index }}"
                                            type="text"
                                            name="sponsors[{{ $index }}][name]"
                                            value="{{ $row['name'] }}"
                                            maxlength="80"
                                            :disabled="removed"
                                            class="form-input !px-3.5 !py-2 !text-sm @error('sponsors.'.$index.'.name') border-red-500/60 @enderror"
                                            placeholder="Sponsor name"
                                        />
                                        @error('sponsors.'.$index.'.name')
                                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="min-w-0 pl-4">
                                        <label for="sponsor-logo-{{ $index }}" class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">
                                            {{ $row['logo_url'] ? 'Replace logo' : 'Logo' }}
                                        </label>
                                        <input
                                            id="sponsor-logo-{{ $index }}"
                                            type="file"
                                            name="sponsors[{{ $index }}][logo]"
                                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                            :disabled="removed"
                                            @change="window.prepareSponsorLogoInput && window.prepareSponsorLogoInput($event)"
                                            class="form-input !px-3 !py-2 !text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-glow/15 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-cyan-glow @error('sponsors.'.$index.'.logo') border-red-500/60 @enderror"
                                        />
                                        <p class="mt-1.5 text-xs leading-relaxed text-mist/70">
                                            JPG, PNG, or WEBP up to 2 MB. Solid backgrounds are removed automatically.@if ($row['logo_url']) Leave blank to keep the current logo.@endif
                                        </p>
                                        @error('sponsors.'.$index.'.logo')
                                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="removed = true"
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400"
                                    aria-label="Remove {{ $row['name'] !== '' ? $row['name'] : 'sponsor' }}"
                                >
                                    <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                            <div x-show="removed" x-cloak class="flex items-center justify-between gap-3 text-sm text-mist">
                                <span>{{ $row['name'] !== '' ? $row['name'] : 'This sponsor' }} will be removed when you save.</span>
                                <button type="button" @click="removed = false" class="text-xs font-semibold text-mint">UNDO</button>
                            </div>
                        </div>
                    @endforeach

                    <template x-for="row in rows" :key="row.index">
                        <div class="mt-3 rounded-xl border border-dashed border-mint/30 bg-void/50 px-6 py-4">
                            <div x-show="!row.removed" class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div class="grid min-w-0 flex-1 gap-4 sm:grid-cols-2">
                                    <div class="min-w-0 pl-4">
                                        <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Name</label>
                                        <input
                                            type="text"
                                            :name="`sponsors[${row.index}][name]`"
                                            :disabled="row.removed"
                                            maxlength="80"
                                            class="form-input !px-3.5 !py-2 !text-sm"
                                            placeholder="Sponsor name"
                                        />
                                    </div>
                                    <div class="min-w-0 pl-4">
                                        <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Logo</label>
                                        <input
                                            type="file"
                                            :name="`sponsors[${row.index}][logo]`"
                                            :disabled="row.removed"
                                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                            @change="window.prepareSponsorLogoInput && window.prepareSponsorLogoInput($event)"
                                            class="form-input !px-3 !py-2 !text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-glow/15 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-cyan-glow"
                                        />
                                        <p class="mt-1.5 text-xs leading-relaxed text-mist/70">JPG, PNG, or WEBP up to 2 MB. Solid backgrounds are removed automatically.</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="row.removed = true"
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400"
                                    aria-label="Remove new sponsor"
                                >
                                    <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                            <div x-show="row.removed" x-cloak class="flex items-center justify-between gap-3 text-sm text-mist">
                                <span>This sponsor will not be saved.</span>
                                <button type="button" @click="row.removed = false" class="text-xs font-semibold text-mint">UNDO</button>
                            </div>
                        </div>
                    </template>

                    @if (count($sponsorRows) === 0)
                        <p x-show="rows.every(row => row.removed)" x-cloak class="mt-3 rounded-xl border border-dashed border-tech-border px-5 py-4 text-xs text-mist">
                            No sponsors yet. Add a name and a logo to show them in the public footer.
                        </p>
                    @endif

                    @error('sponsors')
                        <p class="mt-3 text-xs text-red-400">{{ $message }}</p>
                    @enderror

                    <div class="mt-5 flex justify-end border-t border-tech-border pt-5">
                        <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                            <x-icon name="save" class="h-4 w-4" />
                            SAVE
                        </button>
                    </div>
                </div>
            </fieldset>
        </section>
        @endif

        @if ($activeSection === 'about')
        {{-- About Page --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <fieldset>
                <legend class="tech-label text-mint">About Page</legend>
                <div class="mt-5">
                    <x-ui.textarea label="About Text" name="about_text" :value="$values['about_text']" rows="6" hint="Shown on the public About page." />
                </div>
            </fieldset>

            <div class="mt-8 flex justify-end border-t border-tech-border pt-6">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE SETTINGS
                </button>
            </div>
        </section>
        @endif

        @if ($activeSection === 'contact')
        {{-- Contact --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <fieldset>
                <legend class="tech-label text-mint">Contact Information</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-ui.input label="Contact Email" name="contact_email" type="email" :value="$values['contact_email']" placeholder="Noreply.TechTalkGadgetsRepair@gmail.com" hint="Shown in Contact Us, Get in Touch, and related pages." />
                    <x-ui.input label="Contact Phone" name="contact_phone" :value="$values['contact_phone']" placeholder="+63 917 123 4567" hint="Shown in Contact Us, Get in Touch, and related pages." />
                    <x-ui.input label="Office Hours" name="contact_hours" :value="$values['contact_hours']" placeholder="Mon–Sat · 9:00 AM – 6:00 PM" />
                    <x-ui.input label="Facebook Page URL" name="facebook_url" :value="$values['facebook_url']" placeholder="https://www.facebook.com/josh.badillo" hint="Used by the footer Facebook icon." />
                    <x-ui.input label="Address" name="contact_address" :value="$values['contact_address']" class="sm:col-span-2" />
                </div>
            </fieldset>

            <div class="mt-8 flex justify-end border-t border-tech-border pt-6">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE SETTINGS
                </button>
            </div>
        </section>
        @endif

        @if ($activeSection === 'how-to-enroll')
        {{-- Payments --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <fieldset>
                <legend class="tech-label text-mint">Payment Settings</legend>
                <div class="mt-5 space-y-6">
                    <x-ui.textarea label="Payment Instructions" name="payment_instructions" :value="$values['payment_instructions']" rows="5"
                                   hint="Shown to applicants before they submit a payment proof." />

                    <div x-data="{
                        methods: @json(collect($values['payment_methods'])->values()->all()),
                        add() {
                            this.methods.push({ name: '', details: '' });
                        },
                        remove(index) {
                            this.methods.splice(index, 1);
                        },
                    }">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-mist">Official Payment Channels</p>
                                <p class="mt-1 text-xs text-mist/70">These appear in the enrollment wizard and payments page.</p>
                            </div>
                            <button type="button" @click="add" class="btn-outline !px-4 !py-2 !text-xs">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                ADD CHANNEL
                            </button>
                        </div>

                        <template x-for="(method, index) in methods" :key="index">
                            <div class="mt-3 grid items-end gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 sm:grid-cols-12">
                                <div class="sm:col-span-4">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Channel name</label>
                                    <input type="text" :name="`payment_methods[${index}][name]`" x-model="method.name" class="form-input !px-3.5 !py-2 !text-sm" placeholder="GCash" />
                                </div>
                                <div class="sm:col-span-7">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Account details</label>
                                    <input type="text" :name="`payment_methods[${index}][details]`" x-model="method.details" class="form-input !px-3.5 !py-2 !text-sm" placeholder="0917 123 4567 · Juan D." />
                                </div>
                                <div class="flex justify-end sm:col-span-1">
                                    <x-ui.confirm
                                        title="Remove this payment channel?"
                                        message="It will disappear from the enrollment wizard and payments page after you save settings."
                                        confirm-label="REMOVE"
                                        cancel-label="KEEP"
                                    >
                                        <x-slot:trigger>
                                            <button type="button"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400"
                                                    :aria-label="`Remove ${method.name || 'channel'}`">
                                                <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                            </button>
                                        </x-slot:trigger>
                                        <x-slot:confirm>
                                            <button type="button" @click="remove(index)" class="btn-primary flex-1 !py-2.5 !text-sm !bg-none !bg-red-500 !text-starlight hover:!shadow-none">
                                                REMOVE
                                            </button>
                                        </x-slot:confirm>
                                    </x-ui.confirm>
                                </div>
                            </div>
                        </template>

                        <p x-show="methods.length === 0" x-cloak class="mt-3 rounded-xl border border-dashed border-tech-border px-5 py-4 text-xs text-mist">
                            No payment channels configured — add at least one so applicants know where to pay.
                        </p>
                    </div>
                </div>
            </fieldset>

            <div class="mt-8 flex justify-end border-t border-tech-border pt-6">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE SETTINGS
                </button>
            </div>
        </section>
        @endif

        @if ($activeSection === 'techtalk-branch')
        {{-- TechTalk Branches --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <fieldset>
                <legend class="tech-label text-mint">TechTalk Branch Locations</legend>
                <p class="mt-3 text-xs text-mist">Manage the branches displayed on the public TechTalk Branch page and map.</p>

                <div class="mt-5" x-data="{
                    branches: @json(collect($branches)->values()->all()),
                    add() {
                        const nextCode = String.fromCharCode(65 + (this.branches.length % 26));
                        this.branches.push({
                            code: nextCode,
                            name: '',
                            bio: 'FIXED PHONE, MAKES IT NEW! [IPHONE/ANDROID/IPAD/MACBOOK/LAPTOP/PRINTER]',
                            location: '',
                            mapsQuery: '',
                            landmark: '',
                            lat: 14.8205,
                            lng: 120.9568,
                        });
                    },
                    remove(index) {
                        this.branches.splice(index, 1);
                    },
                }">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-mist">Branch Directory</p>
                            <p class="mt-1 text-xs text-mist/70">Each branch appears as a card and map pin on the public TechTalk Branch page.</p>
                        </div>
                        <button type="button" @click="add" class="btn-outline !px-4 !py-2 !text-xs">
                            <x-icon name="plus" class="h-3.5 w-3.5" />
                            ADD BRANCH
                        </button>
                    </div>

                    <template x-for="(branch, index) in branches" :key="index">
                        <div class="mt-4 space-y-4 rounded-xl border border-tech-border bg-void/50 px-5 py-5">
                            <div class="flex items-center justify-between gap-3 border-b border-tech-border/60 pb-3">
                                <p class="font-display text-sm font-bold text-starlight" x-text="branch.name || `Branch ${index + 1}`"></p>
                                <x-ui.confirm
                                    title="Remove this branch?"
                                    message="This branch will be removed from the public TechTalk Branch page after you save settings."
                                    confirm-label="REMOVE"
                                    cancel-label="KEEP"
                                >
                                    <x-slot:trigger>
                                        <button type="button"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400"
                                                :aria-label="`Remove ${branch.name || 'branch'}`">
                                            <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                        </button>
                                    </x-slot:trigger>
                                    <x-slot:confirm>
                                        <button type="button" @click="remove(index)" class="btn-primary flex-1 !py-2.5 !text-sm !bg-none !bg-red-500 !text-starlight hover:!shadow-none">
                                            REMOVE
                                        </button>
                                    </x-slot:confirm>
                                </x-ui.confirm>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-12">
                                <div class="sm:col-span-2">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Pin Code</label>
                                    <input type="text" :name="`branches[${index}][code]`" x-model="branch.code" class="form-input !px-3.5 !py-2 !text-sm" placeholder="A" />
                                </div>
                                <div class="sm:col-span-10">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Branch Name</label>
                                    <input type="text" :name="`branches[${index}][name]`" x-model="branch.name" class="form-input !px-3.5 !py-2 !text-sm" placeholder="TechTalk Gadgets Repair - Guyong" />
                                </div>
                                <div class="sm:col-span-12">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Tagline / Bio</label>
                                    <input type="text" :name="`branches[${index}][bio]`" x-model="branch.bio" class="form-input !px-3.5 !py-2 !text-sm" placeholder="FIXED PHONE, MAKES IT NEW!" />
                                </div>
                                <div class="sm:col-span-12">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Google Map / Waze Label</label>
                                    <input type="text" :name="`branches[${index}][location]`" x-model="branch.location" class="form-input !px-3.5 !py-2 !text-sm" placeholder="Google Map/Waze: TechTalk Gadgets Repair - Guyong Santa Maria" />
                                </div>
                                <div class="sm:col-span-6">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Landmark</label>
                                    <input type="text" :name="`branches[${index}][landmark]`" x-model="branch.landmark" class="form-input !px-3.5 !py-2 !text-sm" placeholder="Harap ng FFHNAS, Guyong, Santa Maria, Bulacan" />
                                </div>
                                <div class="sm:col-span-6">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Google Maps Search Query</label>
                                    <input type="text" :name="`branches[${index}][mapsQuery]`" x-model="branch.mapsQuery" class="form-input !px-3.5 !py-2 !text-sm" placeholder="TechTalk Gadgets Repair - Guyong Santa Maria" />
                                </div>
                                <div class="sm:col-span-6">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Latitude</label>
                                    <input type="number" step="any" :name="`branches[${index}][lat]`" x-model="branch.lat" class="form-input !px-3.5 !py-2 !text-sm" placeholder="14.8205" />
                                </div>
                                <div class="sm:col-span-6">
                                    <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Longitude</label>
                                    <input type="number" step="any" :name="`branches[${index}][lng]`" x-model="branch.lng" class="form-input !px-3.5 !py-2 !text-sm" placeholder="120.9568" />
                                </div>
                            </div>
                        </div>
                    </template>

                    <p x-show="branches.length === 0" x-cloak class="mt-4 rounded-xl border border-dashed border-tech-border px-5 py-4 text-xs text-mist">
                        No branches configured — click ADD BRANCH to add one.
                    </p>
                </div>
            </fieldset>

            <div class="mt-8 flex justify-end border-t border-tech-border pt-6">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE SETTINGS
                </button>
            </div>
        </section>
        @endif
    </form>
</x-layouts.admin>
