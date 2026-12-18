/**
 * Confirm-before-submit dialog used by <x-ui.confirm>.
 * Bound directly to the trigger control so display:contents wrappers
 * cannot swallow the click (a common browser event-retargeting issue).
 */
export default function confirmDialog({ submitName = null, submitValue = null } = {}) {
    return {
        open: false,
        form: null,
        submitting: false,
        submitName,
        submitValue,

        init() {
            this.form = this.$el.closest('form');

            this.$nextTick(() => {
                const control = this.$refs.trigger?.querySelector('button, a')
                    ?? this.$refs.trigger?.firstElementChild;

                if (! control) {
                    return;
                }

                control.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    this.openDialog(control);
                });
            });
        },

        openDialog(control) {
            if (control?.disabled) {
                return;
            }

            this.form = this.form ?? this.$el.closest('form') ?? control?.closest('form');

            if (this.form && ! this.form.checkValidity()) {
                this.form.reportValidity();

                return;
            }

            this.submitting = false;
            this.open = true;
        },

        close() {
            this.open = false;
            this.submitting = false;
        },

        // Named submitConfirmed (not confirm) to avoid colliding with window.confirm.
        submitConfirmed() {
            if (this.submitting || ! this.form) {
                return;
            }

            this.form.querySelectorAll('[data-confirm-field]').forEach((field) => field.remove());

            if (this.submitName) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = this.submitName;
                input.value = this.submitValue ?? '';
                input.setAttribute('data-confirm-field', '');
                this.form.appendChild(input);
            }

            if (! this.form.checkValidity()) {
                this.form.querySelectorAll('[data-confirm-field]').forEach((field) => field.remove());
                this.open = false;
                this.$nextTick(() => this.form.reportValidity());

                return;
            }

            this.submitting = true;
            this.form.requestSubmit();
        },
    };
}
