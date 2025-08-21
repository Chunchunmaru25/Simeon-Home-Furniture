
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const toggleBtn = document.getElementById('menuToggle');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    sidebar.classList.add('collapsed');
    overlay.classList.remove('active');
});

function toggleMenu() {
    const button = document.getElementById('DropdownBtn');
    const menu = document.getElementById('DropdownMenu');

    menu.classList.toggle('show');
    button.classList.toggle('rotate');
}