import './bootstrap';
import 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('riceSidebar');

    if (!sidebar) {
        return;
    }

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => sidebar.classList.toggle('show'));
    });
});
