export default function supportChat({ endpoint, csrf, suggestions = [], welcome = '' } = {}) {
    return {
        open: false,
        sending: false,
        draft: '',
        error: '',
        endpoint,
        csrf,
        suggestions,
        messages: [
            {
                role: 'assistant',
                text: welcome || 'Ask about the public TechTalk website. Sign in for dashboard help.',
            },
        ],

        toggle() {
            this.open = ! this.open;

            if (this.open) {
                this.$nextTick(() => this.$refs.input?.focus());
            }
        },

        askSuggestion(question) {
            this.draft = question;
            this.send();
        },

        async send() {
            const message = this.draft.trim();

            if (message === '' || this.sending) {
                return;
            }

            this.error = '';
            this.sending = true;
            this.messages.push({ role: 'user', text: message });
            this.draft = '';
            this.scrollToLatest();

            try {
                const response = await fetch(this.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ message }),
                });

                const payload = await response.json().catch(() => ({}));

                if (response.status === 422) {
                    this.error = payload?.errors?.message?.[0] || 'Please enter a question about the TechTalk system.';
                    this.messages.pop();
                    this.draft = message;
                    return;
                }

                if (response.status === 429) {
                    this.error = 'Too many questions just now. Please wait a minute and try again.';
                    this.messages.pop();
                    this.draft = message;
                    return;
                }

                if (! response.ok || typeof payload.reply !== 'string' || payload.reply.trim() === '') {
                    this.error = 'Support is unavailable right now. Please try again later.';
                    return;
                }

                this.messages.push({ role: 'assistant', text: payload.reply });
            } catch {
                this.error = 'Support is unavailable right now. Please try again later.';
            } finally {
                this.sending = false;
                this.scrollToLatest();
            }
        },

        scrollToLatest() {
            this.$nextTick(() => {
                const thread = this.$refs.thread;

                if (thread) {
                    thread.scrollTop = thread.scrollHeight;
                }
            });
        },
    };
}
