<x-layouts.admin :pageTitle="'New Certificate Batch'">
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">New Certificate Batch</h2>
                <p class="mt-1 text-xs text-mist">Pick an existing training batch. Approved students will get certificates automatically from the ready template.</p>
            </div>
            <a href="{{ route('admin.certificates.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                <x-icon name="arrow-left" class="h-4 w-4" />
                BACK
            </a>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-tech-border bg-abyss px-6 py-6">
        @if ($availableBatches->isEmpty())
            <div class="rounded-xl border border-tech-border bg-void/50 py-14 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                    <x-icon name="award" class="h-6 w-6 text-mist" />
                </span>
                <p class="mt-4 font-display text-base font-bold text-starlight">No eligible training batches</p>
                <p class="mx-auto mt-1.5 max-w-md text-sm text-mist">
                    Only training batches with approved enrollments and without an existing certificate batch appear here.
                </p>
                <a href="{{ route('admin.batches.index') }}" class="btn-outline mt-6">
                    <x-icon name="calendar-days" class="h-4 w-4" />
                    VIEW TRAINING BATCHES
                </a>
            </div>
        @else
            <form method="POST" action="{{ route('admin.certificates.store') }}" class="mx-auto max-w-xl space-y-5">
                @csrf

                <div>
                    <label for="training_batch_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Training Batch</label>
                    <select id="training_batch_id" name="training_batch_id" class="form-input appearance-none" required>
                        <option value="">Select a batch…</option>
                        @foreach ($availableBatches as $batch)
                            <option value="{{ $batch->id }}" @selected((string) old('training_batch_id') === (string) $batch->id)>
                                {{ $batch->name }} — {{ $batch->program?->title }} ({{ $batch->approved_enrollments_count }} students)
                            </option>
                        @endforeach
                    </select>
                    @error('training_batch_id')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-cyan-glow/20 bg-cyan-glow/5 px-4 py-3 text-sm text-mist">
                    Certificates are created using the TechTalk completion template. Student names are filled in automatically; you can edit individual names before sending.
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                        <x-icon name="award" class="h-4 w-4" />
                        CREATE & GENERATE
                    </button>
                    <a href="{{ route('admin.certificates.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">CANCEL</a>
                </div>
            </form>
        @endif
    </section>
</x-layouts.admin>
