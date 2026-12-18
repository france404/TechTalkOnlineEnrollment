<x-layouts.admin :pageTitle="'Mock data'">
    <section class="rounded-2xl border border-amber-500/30 bg-amber-500/5 px-6 py-4">
        <div class="flex items-start gap-3">
            <x-icon name="triangle-alert" class="mt-0.5 h-5 w-5 shrink-0 text-amber-400" />
            <div>
                <p class="text-sm font-semibold text-amber-300">Developer tools</p>
                <p class="mt-1 text-xs text-mist">
                    Mock data writes real rows to the database. Use this only for local or staging testing.
                </p>
            </div>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        <p class="tech-label text-cyan-glow">Testing</p>
        <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">Generate mock data</h2>
        <p class="mt-2 text-xs text-mist">Create applicants, enrollments, or payments for UI and workflow testing.</p>

        <form method="POST" action="{{ route('admin.testing.mock-data.generate') }}" class="mt-8 max-w-xl space-y-5">
            @csrf

            <x-ui.select
                label="Data type"
                name="type"
                required
                placeholder="Select mock data type"
                :value="old('type')"
                :options="$mockTypes"
            />

            <x-ui.input
                label="Count"
                name="count"
                type="number"
                :value="old('count', 5)"
                required
                hint="Between 1 and 25 records per run."
            />

            <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                <x-icon name="database" class="h-4 w-4" />
                GENERATE
            </button>
        </form>
    </section>
</x-layouts.admin>
