export default function certificateBatchManager({ pageIds = [] } = {}) {
    return {
        selected: [],
        pageIds: pageIds.map((id) => Number(id)),
        previewOpen: false,
        previewUrl: '',
        previewName: '',
        previewLoading: false,
        previewError: false,

        toggle(id, checked) {
            const certificateId = Number(id);

            if (checked) {
                if (! this.selected.includes(certificateId)) {
                    this.selected.push(certificateId);
                }

                return;
            }

            this.selected = this.selected.filter((value) => value !== certificateId);
        },

        toggleAll(checked) {
            if (checked) {
                this.selected = [...new Set([...this.selected, ...this.pageIds])];

                return;
            }

            this.selected = this.selected.filter((id) => ! this.pageIds.includes(id));
        },

        allSelectableSelected() {
            return this.pageIds.length > 0
                && this.pageIds.every((id) => this.selected.includes(id));
        },

        someSelectableSelected() {
            return this.pageIds.some((id) => this.selected.includes(id));
        },

        syncSelectedFields(form) {
            form.querySelectorAll('[data-selected-certificate]').forEach((field) => field.remove());

            this.selected.forEach((id) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'certificate_ids[]';
                input.value = String(id);
                input.setAttribute('data-selected-certificate', '');
                form.appendChild(input);
            });
        },

        openPreview(url, name) {
            this.previewName = name;
            this.previewError = false;
            this.previewLoading = true;
            this.previewUrl = `${url}${url.includes('?') ? '&' : '?'}t=${Date.now()}`;
            this.previewOpen = true;
        },

        closePreview() {
            this.previewOpen = false;
            this.previewUrl = '';
            this.previewName = '';
            this.previewLoading = false;
            this.previewError = false;
        },
    };
}
