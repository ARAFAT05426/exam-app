import search from './search';
import cart from './cart';
import './bootstrap';

window.Alpine = Alpine;

// Register the cart store when Alpine initializes
document.addEventListener('alpine:init', () => {
    Alpine.store('cart', cart());
    Alpine.store('search', search());
});
