export function registerSearchableSelect(Alpine) {
    Alpine.data('searchableSelect', (config = {}) => ({
        open: false,
        query: '',
        options: config.options ?? [],
        selected: config.initial != null ? String(config.initial) : '',
        placeholder: config.placeholder ?? 'All',
        get selectedLabel() {
            const match = this.options.find((option) => String(option.value) === String(this.selected));

            return match ? match.label : '';
        },
        get filteredOptions() {
            const term = this.query.trim().toLowerCase();

            if (term === '') {
                return this.options;
            }

            return this.options.filter((option) => String(option.label).toLowerCase().includes(term));
        },
        toggle() {
            this.open = ! this.open;

            if (this.open) {
                this.$nextTick(() => this.$refs.search?.focus());
            }
        },
        choose(option) {
            this.selected = String(option.value);
            this.query = '';
            this.open = false;
            this.apply();
        },
        clear() {
            this.selected = '';
            this.query = '';
            this.open = false;
            this.apply();
        },
        apply() {
            const form = this.$root.closest('form');

            if (! form) {
                return;
            }

            this.$nextTick(() => {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            });
        },
    }));
}
