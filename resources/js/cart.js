export default function cart() {
    return {
        open: false,
        init() {
            // window.addEventListener('open-cart', () => {
            //     this.openCart();
            // });
        },
        toggle() {
            this.open = !this.open;
        },
        openCart() {
            this.open = true;
        },
        close() {
            this.open = false;
        }
    };
}

