
function darkmodetoggle() {
    const toggle = document.getElementById('darkmode-toggle');
    const themeStyle = document.getElementById('theme-style');

    if (toggle.checked) {
        themeStyle.setAttribute('href', '/css/darkmode.css');
        localStorage.setItem('theme', 'dark');
    } else {
        themeStyle.setAttribute('href', '/css/lightmode.css');
        localStorage.setItem('theme', 'light');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('darkmode-toggle');
    const themeStyle = document.getElementById('theme-style');
    const isDark = localStorage.getItem('theme') === 'dark';

    toggle.checked = isDark;
    themeStyle.setAttribute('href', isDark ?
        '/css/darkmode.css' :
        '/css/lightmode.css');
});