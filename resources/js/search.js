export default function search() {
    return {
        open: false,
        init() {
            window.addEventListener('open-search', () => {
                this.openSearch();
            });
        },
        toggle() {
            this.open = !this.open;
        },
        openSearch() {
            this.open = true;
        },
        close() {
            this.open = false;
            // Let Volt reset the query/results
            Livewire.dispatch('resetSearch');
        }
    };
}
