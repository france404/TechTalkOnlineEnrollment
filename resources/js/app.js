import Alpine from 'alpinejs';
import { createIcons } from 'lucide';
import certificateBatchManager from './certificate-batch-manager';
import confirmDialog from './confirm-dialog';
import supportChat from './support-chat';
import { icons } from './icons';

window.Alpine = Alpine;

Alpine.data('confirmDialog', confirmDialog);
Alpine.data('certificateBatchManager', certificateBatchManager);
Alpine.data('supportChat', supportChat);

/**
 * Strip solid corner backgrounds from a logo and return a transparent PNG File.
 */
async function stripLogoBackground(file, tolerance = 36) {
    if (!file || !file.type.startsWith('image/')) {
        return file;
    }

    const bitmap = await createImageBitmap(file);
    const maxEdge = 1600;
    const scale = Math.min(1, maxEdge / Math.max(bitmap.width, bitmap.height));
    const width = Math.max(1, Math.round(bitmap.width * scale));
    const height = Math.max(1, Math.round(bitmap.height * scale));
    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;

    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(bitmap, 0, 0, width, height);
    bitmap.close();
    const image = ctx.getImageData(0, 0, width, height);
    const { data } = image;
    const pixelCount = width * height;
    const visited = new Uint8Array(pixelCount);
    const backgrounds = [];

    const sampleIndexes = [0, width - 1, (height - 1) * width, (height - 1) * width + (width - 1)];

    sampleIndexes.forEach((index) => {
        const offset = index * 4;
        const alpha = data[offset + 3];

        if (alpha < 16) {
            return;
        }

        backgrounds.push([data[offset], data[offset + 1], data[offset + 2]]);
    });

    if (backgrounds.length === 0) {
        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
        return new File([blob], file.name.replace(/\.\w+$/, '.png'), { type: 'image/png' });
    }

    const matchesBackground = (r, g, b) =>
        backgrounds.some(
            ([br, bg, bb]) =>
                Math.abs(r - br) <= tolerance &&
                Math.abs(g - bg) <= tolerance &&
                Math.abs(b - bb) <= tolerance,
        );

    const queue = [];

    for (let x = 0; x < width; x += 1) {
        queue.push(x, (height - 1) * width + x);
    }

    for (let y = 0; y < height; y += 1) {
        queue.push(y * width, y * width + (width - 1));
    }

    while (queue.length > 0) {
        const index = queue.pop();

        if (visited[index]) {
            continue;
        }

        visited[index] = 1;
        const offset = index * 4;
        const r = data[offset];
        const g = data[offset + 1];
        const b = data[offset + 2];
        const a = data[offset + 3];

        if (a < 16 || !matchesBackground(r, g, b)) {
            continue;
        }

        data[offset] = 0;
        data[offset + 1] = 0;
        data[offset + 2] = 0;
        data[offset + 3] = 0;

        const x = index % width;
        const y = Math.floor(index / width);

        if (x > 0) {
            queue.push(index - 1);
        }

        if (x + 1 < width) {
            queue.push(index + 1);
        }

        if (y > 0) {
            queue.push(index - width);
        }

        if (y + 1 < height) {
            queue.push(index + width);
        }
    }

    ctx.putImageData(image, 0, 0);

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));

    return new File([blob], file.name.replace(/\.\w+$/, '.png'), { type: 'image/png' });
}

window.stripLogoBackground = stripLogoBackground;

/**
 * Replace a file input's selected logo with a transparent-background PNG.
 */
window.prepareSponsorLogoInput = async function prepareSponsorLogoInput(event) {
    const input = event.target;
    const file = input.files?.[0];

    if (!file || input.dataset.stripping === '1') {
        return;
    }

    input.dataset.stripping = '1';
    input.disabled = true;

    try {
        const cleaned = await stripLogoBackground(file);
        const transfer = new DataTransfer();
        transfer.items.add(cleaned);
        input.files = transfer.files;
    } catch (error) {
        console.error('Unable to strip logo background', error);
    } finally {
        input.disabled = false;
        delete input.dataset.stripping;
    }
};

/**
 * File upload component with preview and client-side validation feedback.
 */
Alpine.data('emailOutbox', ({ messagesUrl, clearUrl, csrf, initialMessages = [] }) => ({
    messages: initialMessages,
    selectedId: null,
    polling: false,
    clearing: false,
    timer: null,
    get selected() {
        return this.messages.find((message) => message.id === this.selectedId) || null;
    },
    init() {
        if (this.messages.length > 0) {
            this.selectedId = this.messages[0].id;
        }
        this.poll();
        this.timer = setInterval(() => this.poll(), 3000);
        this.$el.addEventListener('alpine:destroying', () => {
            if (this.timer) {
                clearInterval(this.timer);
            }
        }, { once: true });
    },
    async poll() {
        this.polling = true;
        try {
            const response = await fetch(messagesUrl, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!response.ok) {
                return;
            }
            const payload = await response.json();
            this.messages = payload.messages || [];
            if (this.selectedId && !this.messages.some((message) => message.id === this.selectedId)) {
                this.selectedId = this.messages[0]?.id || null;
            }
        } finally {
            this.polling = false;
        }
    },
    select(id) {
        this.selectedId = id;
    },
    formatTime(value) {
        if (!value) {
            return '—';
        }
        try {
            return new Date(value).toLocaleString();
        } catch (error) {
            return value;
        }
    },
    previewHtml(message) {
        if (message.html) {
            return message.html;
        }
        const text = message.text || 'No body.';
        return `<pre style="font-family: ui-monospace, monospace; white-space: pre-wrap; padding: 1rem; color: #111;">${this.escapeHtml(text)}</pre>`;
    },
    escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;');
    },
    async clearInbox() {
        if (this.messages.length === 0 || this.clearing) {
            return;
        }
        if (!window.confirm('Clear all captured emails from the outbox?')) {
            return;
        }
        this.clearing = true;
        try {
            const response = await fetch(clearUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
                body: JSON.stringify({}),
            });
            if (response.ok) {
                this.messages = [];
                this.selectedId = null;
            }
        } finally {
            this.clearing = false;
        }
    },
}));

Alpine.data('fileUpload', ({ name, existing = null }) => ({
    fileName: existing ? existing.name : '',
    fileMeta: existing ? existing.meta : '',
    previewUrl: null,
    maxBytes: 4 * 1024 * 1024,

    handleFile(event) {
        const file = event.target.files[0];

        if (!file) {
            return;
        }

        this.fileName = file.name;
        this.fileMeta = this.formatBytes(file.size);
        this.previewUrl = null;

        if (file.size > this.maxBytes) {
            this.fileMeta = `${this.formatBytes(file.size)} — exceeds the 4MB limit`;
        }

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (readerEvent) => {
                this.previewUrl = readerEvent.target.result;
            };
            reader.readAsDataURL(file);
        }
    },

    formatBytes(bytes) {
        if (bytes < 1024) {
            return `${bytes} B`;
        }
        if (bytes < 1024 * 1024) {
            return `${(bytes / 1024).toFixed(1)} KB`;
        }

        return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
    },
}));

/**
 * Public achievements gallery slider.
 */
Alpine.data('achievementSlider', (images = []) => ({
    active: 0,
    images: Array.isArray(images) ? images : [],
    timer: null,

    get current() {
        return this.images[this.active] ?? null;
    },

    get total() {
        return this.images.length;
    },

    init() {
        if (this.total > 1) {
            this.start();
        }
    },

    next() {
        if (this.total < 2) {
            return;
        }

        this.active = (this.active + 1) % this.total;
    },

    previous() {
        if (this.total < 2) {
            return;
        }

        this.active = (this.active - 1 + this.total) % this.total;
    },

    goTo(index) {
        if (index < 0 || index >= this.total) {
            return;
        }

        this.active = index;
        this.restart();
    },

    start() {
        this.stop();

        if (this.total < 2) {
            return;
        }

        this.timer = setInterval(() => {
            this.next();
        }, 5000);
    },

    stop() {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    },

    restart() {
        this.start();
    },
}));

/**
 * Public Techtalk branch store locator (Leaflet + OpenStreetMap).
 */
Alpine.data('branchLocator', (branches = []) => ({
    branches: Array.isArray(branches) ? branches : [],
    selected: 0,
    map: null,
    markers: [],
    leaflet: null,

    init() {
        this.$nextTick(() => {
            this.initMap();
        });
    },

    async initMap() {
        const mapEl = this.$refs.map;

        if (!mapEl || this.branches.length === 0 || this.map) {
            return;
        }

        const [{ default: leaflet }] = await Promise.all([
            import('leaflet'),
            import('leaflet/dist/leaflet.css'),
        ]);

        this.leaflet = leaflet;

        this.map = leaflet.map(mapEl, {
            scrollWheelZoom: false,
        });

        leaflet.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
        }).addTo(this.map);

        this.markers = this.branches.map((branch, index) => {
            const marker = leaflet.marker([branch.lat, branch.lng], {
                icon: this.createMarkerIcon(branch.code, index === this.selected),
                title: branch.name,
            }).addTo(this.map);

            marker.on('click', () => {
                this.select(index);
            });

            return marker;
        });

        this.fitToBranches();
        this.select(0, false);

        setTimeout(() => {
            this.map?.invalidateSize();
            this.fitToBranches();
        }, 100);
    },

    createMarkerIcon(code, isActive) {
        const background = isActive ? '#5FFFA1' : '#0C141B';
        const color = isActive ? '#05090D' : '#5FFFA1';
        const border = isActive ? '#5FFFA1' : '#5FFFA1';

        return this.leaflet.divIcon({
            className: 'branch-marker',
            html: `<div style="
                display:flex;align-items:center;justify-content:center;
                width:36px;height:36px;border-radius:9999px;
                background:${background};color:${color};
                border:2px solid ${border};
                font-family:Orbitron,sans-serif;font-size:12px;font-weight:700;
                box-shadow:0 0 16px rgba(95,255,161,0.35);
            ">${code}</div>`,
            iconSize: [36, 36],
            iconAnchor: [18, 18],
            popupAnchor: [0, -18],
        });
    },

    select(index, shouldFocus = true) {
        if (index < 0 || index >= this.branches.length) {
            return;
        }

        this.selected = index;

        this.markers.forEach((marker, markerIndex) => {
            marker.setIcon(this.createMarkerIcon(this.branches[markerIndex].code, markerIndex === index));
        });

        if (shouldFocus && this.map) {
            const branch = this.branches[index];
            this.map.setView([branch.lat, branch.lng], 16, { animate: true });
        }

        this.$nextTick(() => {
            const card = document.getElementById(`branch-card-${index}`);

            if (card) {
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    },

    fitToBranches() {
        if (!this.map || this.branches.length === 0) {
            return;
        }

        const bounds = this.leaflet.latLngBounds(this.branches.map((branch) => [branch.lat, branch.lng]));
        this.map.fitBounds(bounds, { padding: [48, 48], maxZoom: 14 });
    },

    googleMapsUrl(branch) {
        return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(branch.mapsQuery)}`;
    },

    wazeUrl(branch) {
        return `https://waze.com/ul?q=${encodeURIComponent(branch.mapsQuery)}&navigate=yes`;
    },
}));

/**
 * Render all Lucide icons found in the document.
 */
function renderIcons() {
    if (!document.querySelector('i[data-lucide]')) {
        return;
    }

    createIcons({ icons });

    document.querySelectorAll('svg.lucide').forEach((svg) => {
        svg.removeAttribute('data-lucide');
    });
}

function bootCharts() {
    if (!document.querySelector('#monthlyChart, #statusChart')) {
        return;
    }

    import('chart.js/auto').then(({ default: Chart }) => {
        window.Chart = Chart;
        document.dispatchEvent(new Event('charts:ready'));
    });
}

let iconObserverTimer = null;

/**
 * Re-render icons when Alpine or Blade partials mutate the DOM,
 * debounced so rapid changes only trigger one pass.
 */
function observeIconRendering() {
    const observer = new MutationObserver(() => {
        clearTimeout(iconObserverTimer);
        iconObserverTimer = setTimeout(renderIcons, 80);
    });

    observer.observe(document.body, { childList: true, subtree: true });
}

document.addEventListener('DOMContentLoaded', () => {
    renderIcons();
    observeIconRendering();
    bootCharts();
});

document.addEventListener('alpine:initialized', renderIcons);

Alpine.start();
