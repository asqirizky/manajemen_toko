import './bootstrap';

const root = document.documentElement;
const toggleButton = document.getElementById('sidebar-toggle');
const overlay = document.getElementById('sidebar-overlay');

const isOpen = () => root.classList.contains('sidebar-open');
const setOpen = (open) => root.classList.toggle('sidebar-open', open);

toggleButton?.addEventListener('click', () => setOpen(!isOpen()));
overlay?.addEventListener('click', () => setOpen(false));

window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setOpen(false);
    }
});
