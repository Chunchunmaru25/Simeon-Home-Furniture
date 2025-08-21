
(function () {
    var theme = localStorage.getItem('theme') || 'light';
    var link = document.getElementById('theme-style');
    var href = theme === 'dark' ? "{{ asset('css/darkmode.css') }}" : "{{ asset('css/lightmode.css') }}";
    if (link) {
        link.setAttribute('href', href);
    }
})();
