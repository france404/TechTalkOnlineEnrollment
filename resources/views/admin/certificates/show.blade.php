<x-layouts.admin :pageTitle="'Manage Certificates'">
    <div
        x-data="certificateBatchManager({ pageIds: @js($certificates->pluck('id')->map(fn ($id) => (int) $id)->values()) })"
        class="space-y-6"
    >
        <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <p class="tech-label text-mist/60">Certificate Batch</p>
                    <h2 class="mt-1 font-display text-lg font-bold uppercase text-starlight">
                        {{ $certificateBatch->trainingBatch?->name ?? '—' }}
                    </h2>
                    <p class="mt-1 text-sm text-mist">{{ $certificateBatch->trainingBatch?->program?->title }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="badge border border-tech-border bg-void text-mist">{{ $certificateBatch->trainingBatch?->code }}</span>
                        <span class="badge border {{ match ($certificateBatch->status) {
                            'sent' => 'border-mint/30 bg-mint/10 text-mint',
                            'partially_sent' => 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow',
                            'generated' => 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop',
                            default => 'border-tech-border bg-void text-mist',
                        } }}">{{ $certificateBatch->statusLabel() }}</span>
                        <span class="badge border border-tech-border bg-void text-mist">
                            {{ $certificateBatch->released_certificates_count }}
                            /
                            {{ $certificateBatch->certificates_count }} sent
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.certificates.index') }}" class="btn-ghost !px-4 !py-2 !text-sm">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        BACK
                    </a>
                    <form
                        method="POST"
                        action="{{ route('admin.certificates.download-selected', $certificateBatch) }}"
                        x-on:submit="syncSelectedFields($event.target)"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="btn-ghost !px-4 !py-2 !text-sm"
                            :disabled="selected.length === 0"
                            :class="{ 'opacity-40 cursor-not-allowed': selected.length === 0 }"
                        >
                            <x-icon name="download" class="h-4 w-4" />
                            <span x-text="selected.length > 0 ? `DOWNLOAD SELECTED (${selected.length})` : 'DOWNLOAD SELECTED'"></span>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.certificates.generate', $certificateBatch) }}">
                        @csrf
                        <button type="submit" class="btn-outline !px-4 !py-2 !text-sm">
                            <x-icon name="refresh-cw" class="h-4 w-4" />
                            REGENERATE ALL
                        </button>
                    </form>
                    <form
                        method="POST"
                        action="{{ route('admin.certificates.send-all', $certificateBatch) }}"
                        x-on:submit="syncSelectedFields($event.target)"
                    >
                        @csrf
                        <x-ui.confirm
                            title="Send selected certificates?"
                            message="Only checked students will receive an email and see the certificate on their portal. Unchecked students will not receive anything."
                            confirm-label="SEND SELECTED"
                            cancel-label="CANCEL"
                            tone="primary"
                            waiting-title="Sending certificates"
                            waiting-message="Emails are being sent. Please wait and do not close this page."
                        >
                            <x-slot:trigger>
                                <button
                                    type="button"
                                    class="btn-primary !px-4 !py-2 !text-sm"
                                    :disabled="selected.length === 0"
                                    :class="{ 'opacity-40 cursor-not-allowed': selected.length === 0 }"
                                >
                                    <x-icon name="send" class="h-4 w-4" />
                                    <span x-text="selected.length > 0 ? `SEND SELECTED (${selected.length})` : 'SEND SELECTED'"></span>
                                </button>
                            </x-slot:trigger>
                        </x-ui.confirm>
                    </form>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            <div class="overflow-x-auto">
                <table class="tech-table min-w-[1040px]">
                    <thead>
                        <tr>
                            <th class="w-12">
                                <input
                                    type="checkbox"
                                    class="h-4 w-4 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint focus:outline-none focus:ring-2 focus:ring-mint/30"
                                    :checked="allSelectableSelected()"
                                    :indeterminate.prop="someSelectableSelected() && !allSelectableSelected()"
                                    x-on:change="toggleAll($event.target.checked)"
                                    title="Select all on this page"
                                    aria-label="Select all certificates on this page"
                                />
                            </th>
                            <th>Student</th>
                            <th>Certificate Name</th>
                            <th>Number</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($certificates as $certificate)
                            <tr>
                                <td>
                                    <input
                                        type="checkbox"
                                        value="{{ $certificate->id }}"
                                        class="h-4 w-4 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint focus:outline-none focus:ring-2 focus:ring-mint/30"
                                        :checked="selected.includes({{ $certificate->id }})"
                                        x-on:change="toggle({{ $certificate->id }}, $event.target.checked)"
                                        aria-label="Select certificate for {{ $certificate->user?->full_name }}"
                                    />
                                </td>
                                <td>
                                    <p class="text-sm font-semibold text-starlight">{{ $certificate->user?->full_name }}</p>
                                    <p class="mt-0.5 break-email text-xs text-mist">{{ $certificate->user?->email }}</p>
                                </td>
                                <td>
                                    <form method="POST"
                                          action="{{ route('admin.certificates.update-recipient', [$certificateBatch, $certificate]) }}"
                                          class="flex min-w-[16rem] items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text"
                                               name="recipient_name"
                                               value="{{ old('recipient_name', $certificate->recipient_name) }}"
                                               class="form-input !py-2 !text-sm"
                                               maxlength="120"
                                               required />
                                        <button type="submit" class="btn-ghost !px-3 !py-2 !text-xs" title="Save name & regenerate">
                                            <x-icon name="save" class="h-3.5 w-3.5" />
                                        </button>
                                    </form>
                                </td>
                                <td class="font-tech text-xs tracking-wider text-cyan-glow">{{ $certificate->certificate_number }}</td>
                                <td>
                                    <span class="badge border {{ match ($certificate->status) {
                                        'released' => 'border-mint/30 bg-mint/10 text-mint',
                                        'generated' => 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop',
                                        default => 'border-tech-border bg-void text-mist',
                                    } }}">{{ $certificate->statusLabel() }}</span>
                                    @if ($certificate->sent_at)
                                        <p class="mt-1 text-[11px] text-mist">Sent {{ $certificate->sent_at->format('M j, Y g:i A') }}</p>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.certificates.download', [$certificateBatch, $certificate]) }}"
                                            class="btn-ghost !px-3 !py-1.5 !text-xs"
                                        >
                                            <x-icon name="download" class="h-3.5 w-3.5" />
                                            DOWNLOAD
                                        </a>
                                        <button
                                            type="button"
                                            class="btn-ghost !px-3 !py-1.5 !text-xs"
                                            x-on:click="openPreview(
                                                @js(route('admin.certificates.preview', [$certificateBatch, $certificate])),
                                                @js($certificate->recipient_name)
                                            )"
                                        >
                                            <x-icon name="eye" class="h-3.5 w-3.5" />
                                            PREVIEW
                                        </button>
                                        <form method="POST" action="{{ route('admin.certificates.send-one', [$certificateBatch, $certificate]) }}">
                                            @csrf
                                            <x-ui.confirm
                                                title="Send this certificate?"
                                                :message="'Email and release the certificate for '.$certificate->recipient_name.'?'"
                                                confirm-label="SEND"
                                                cancel-label="CANCEL"
                                                tone="primary"
                                                waiting-title="Sending certificate"
                                                waiting-message="The certificate email is being sent. Please wait and do not close this page."
                                            >
                                                <x-slot:trigger>
                                                    <button type="button" class="btn-outline !px-3 !py-1.5 !text-xs">
                                                        <x-icon name="send" class="h-3.5 w-3.5" />
                                                        {{ $certificate->isReleased() ? 'RESEND' : 'SEND' }}
                                                    </button>
                                                </x-slot:trigger>
                                            </x-ui.confirm>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="!py-14 text-center text-sm text-mist">
                                    <div class="table-empty">No certificates in this batch yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-ui.pagination :paginator="$certificates" label="certificates" />
        </section>

        {{-- Preview modal --}}
        <template x-teleport="body">
            <div
                x-show="previewOpen"
                x-cloak
                x-transition.opacity.duration.200ms
                class="fixed inset-0 z-[80] flex items-center justify-center bg-void/90 p-5 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                aria-label="Certificate preview"
                x-on:click.self="closePreview()"
                x-on:keydown.escape.window="if (previewOpen) closePreview()"
            >
                <div class="glass-panel flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-tech-border px-4 py-4 sm:px-5">
                        <div class="min-w-0">
                            <p class="tech-label text-mist/60">Certificate Preview</p>
                            <h3 class="mt-1 break-words font-display text-base font-bold uppercase text-starlight" x-text="previewName"></h3>
                        </div>
                        <button type="button" class="btn-ghost !px-3 !py-2 !text-xs" x-on:click="closePreview()">
                            CLOSE
                        </button>
                    </div>
                    <div class="relative flex min-h-[18rem] flex-1 items-center justify-center overflow-auto bg-void/40 p-5">
                        <div x-show="previewLoading" class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                            <x-icon name="loader" class="h-8 w-8 animate-spin text-mint" />
                            <p class="text-sm text-mist">Loading certificate…</p>
                        </div>
                        <img
                            x-show="!previewLoading && previewUrl && !previewError"
                            :src="previewUrl"
                            :alt="previewName"
                            class="max-h-[75vh] w-auto max-w-full rounded-lg border border-tech-border shadow-lg"
                            x-on:load="previewLoading = false"
                            x-on:error="previewLoading = false; previewError = true"
                        />
                        <p x-show="previewError" x-cloak class="text-sm text-red-400">
                            Could not load the certificate preview. Try regenerating first.
                        </p>
                    </div>
                </div>
            </div>
        </template>
    </div>

</x-layouts.admin>
