const openBtn = document.getElementById('openAccountMenu');
    const sidebar = document.querySelector('.account-sidebar-wrapper');
    const backdrop = document.getElementById('accountBackdrop');

    function openSidebar() {
        sidebar.classList.add('show');
        backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (openBtn) {
        openBtn.addEventListener('click', openSidebar);
    }

    // click outside
    backdrop.addEventListener('click', closeSidebar);

    // auto close when clicking menu link (mobile)
    document.querySelectorAll('.account-menu-clean a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 991) {
                closeSidebar();
            }
        });
    });

    