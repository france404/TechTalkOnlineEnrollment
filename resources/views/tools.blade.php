<x-layouts.public title="Tools">
    <section class="relative overflow-hidden bg-void tech-grid">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-32 top-0 h-96 w-96 rounded-full bg-mint/10 blur-[130px]"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-cyan-glow/10 blur-[110px]"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-16 sm:px-10 lg:px-14 lg:py-20">
            <div class="max-w-3xl">
                <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-4 py-1.5 text-mint">Repair Tools</span>
                <h1 class="display-heading mt-6 text-4xl sm:text-6xl lg:text-7xl">
                    Shop the <span class="gradient-text glow-text">Bench Kit</span>
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-mist">
                    Browse professional repair tools available from TechTalk. Check price and stock, then inquire if you want to buy.
                </p>
            </div>
        </div>
    </section>

    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-10 lg:px-14">
            @if ($tools->isEmpty())
                <div class="neon-card rounded-2xl p-10 text-center">
                    <p class="text-mist">Repair tools will appear here soon.</p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($tools as $tool)
                        @include('partials.tool-card', ['tool' => $tool])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
