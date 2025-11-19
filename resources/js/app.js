import search from './search';
import filter from './filter';
import cart from './cart';
import './bootstrap';
import './editor';

window.Alpine = Alpine;

// Register the cart store when Alpine initializes
document.addEventListener('alpine:init', () => {
    Alpine.store('cart', cart());
    Alpine.store('filter', filter());
    Alpine.store('search', search());
});
