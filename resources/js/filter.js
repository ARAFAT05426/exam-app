export default function filter() {
    return {
        showFilters: false,

        toggle() {
            this.showFilters = !this.showFilters;
        },

        show() {
            this.showFilters = true;
        },

        hide() {
            this.showFilters = false;
        }
    }
}
