<x-layouts.admin :pageTitle="'QR Code Generator'">
    <section
        class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8"
        x-data="{
            target: @js($defaultTarget),
            urls: @js($urls),
            imageBase: @js(url('/admin/qr-codes/image')),
            previewKey: 0,
            copied: false,
            get destinationUrl() {
                return this.urls[this.target] ?? '';
            },
            get previewSrc() {
                return this.imageBase + '/' + encodeURIComponent(this.target) + '?v=' + this.previewKey;
            },
            get downloadHref() {
                return this.imageBase + '/' + encodeURIComponent(this.target) + '?download=1';
            },
            generate() {
                this.previewKey++;
                this.copied = false;
            },
            async copyUrl() {
                try {
                    await navigator.clipboard.writeText(this.destinationUrl);
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                } catch (e) {
                    this.$refs.urlInput?.select();
                }
            }
        }"
    >
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Marketing Tools</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">QR Code Generator</h2>
                <p class="mt-2 max-w-2xl text-xs text-mist">
                    Choose a public page, generate a QR code, then print or share it. Scanning the code opens that page in the visitor&rsquo;s browser.
                </p>
            </div>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-2">
            <div class="space-y-6">
                <fieldset>
                    <legend class="tech-label text-mint">Destination</legend>
                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="qr-target" class="mb-2 flex items-center gap-1.5 text-sm font-medium text-mist">
                                Target page
                                <span class="text-mint">*</span>
                            </label>
                            <div class="relative">
                                <select
                                    id="qr-target"
                                    name="target"
                                    x-model="target"
                                    @change="generate()"
                                    class="form-input appearance-none pr-10"
                                >
                                    @foreach ($options as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-icon name="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-mist" />
                            </div>
                            <p class="mt-1.5 text-xs text-mist/70">Home Page, Login, Register, and other public pages visitors can open without an admin account.</p>
                        </div>

                        <div>
                            <label for="qr-url" class="mb-2 block text-sm font-medium text-mist">Destination URL</label>
                            <div class="flex min-w-0 gap-2">
                                <input
                                    id="qr-url"
                                    type="text"
                                    x-ref="urlInput"
                                    :value="destinationUrl"
                                    readonly
                                    class="form-input min-w-0 flex-1 font-mono text-xs"
                                />
                                <button type="button" @click="copyUrl()" class="btn-outline !px-3 !py-2.5 !text-sm" :title="copied ? 'Copied' : 'Copy URL'">
                                    <x-icon name="copy" class="h-4 w-4" />
                                    <span class="sr-only" x-text="copied ? 'Copied' : 'Copy URL'"></span>
                                </button>
                            </div>
                            <p class="mt-1.5 text-xs text-mint" x-cloak x-show="copied">URL copied to clipboard.</p>
                        </div>
                    </div>
                </fieldset>

                <div class="flex flex-wrap gap-3">
                    <button type="button" @click="generate()" class="btn-primary !px-5 !py-2.5 !text-sm">
                        <x-icon name="qr-code" class="h-4 w-4" />
                        Generate QR Code
                    </button>
                    <a :href="downloadHref" class="btn-outline !px-5 !py-2.5 !text-sm">
                        <x-icon name="download" class="h-4 w-4" />
                        Download SVG
                    </a>
                </div>
            </div>

            <div class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-tech-border bg-carbon/40 px-4 py-6 sm:px-6 sm:py-8">
                <p class="tech-label mb-4 text-mist/60">Preview</p>
                <div class="w-full max-w-64 rounded-xl border border-tech-border bg-white p-3 shadow-[0_0_32px_rgba(0,229,255,0.08)] sm:p-4">
                    <img
                        :src="previewSrc"
                        :alt="'QR code for ' + (destinationUrl || 'selected page')"
                        class="mx-auto h-auto w-full max-w-64 object-contain"
                        width="256"
                        height="256"
                    />
                </div>
                <p class="mt-4 max-w-full break-all text-center text-xs text-mist" x-text="destinationUrl"></p>
            </div>
        </div>
    </section>
</x-layouts.admin>
