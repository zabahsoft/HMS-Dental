import './bootstrap';

window.addEventListener('print-prescription', event => {
    window.open(event.detail.url, '_blank');
});