
// PROFILE TOOGLE
document.addEventListener('DOMContentLoaded', function () {
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');

    profileToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        profileDropdown.classList.toggle('active');
    });

    document.addEventListener('click', function (e) {
        if (!profileDropdown.contains(e.target) && !profileToggle.contains(e.target)) {
            profileDropdown.classList.remove('active');
        }
    });
});
// END PROFILE TOOGLE


// SIDEBAR TOOGLE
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

function toggleMenu(button) {
    const menu = button.nextElementSibling;
    const isOpen = menu.classList.contains('show');

    document.querySelectorAll('.DropdownMenu').forEach(m => m.classList.remove('show'));
    document.querySelectorAll('.menu-item').forEach(b => b.classList.remove('rotate'));

    if (!isOpen) {
        menu.classList.add('show');
        button.classList.add('rotate');
    }
}

document.addEventListener('click', function (event) {
    if (!event.target.closest('.menu-item') && !event.target.closest('.DropdownMenu')) {
        document.querySelectorAll('.DropdownMenu').forEach(m => m.classList.remove('show'));
        document.querySelectorAll('.menu-item').forEach(b => b.classList.remove('rotate'));
    }
});
// function toggleMenu() {
//     const button = document.getElementById('DropdownBtn');
//     const menu = document.getElementById('DropdownMenu');

//     menu.classList.toggle('show');
//     button.classList.toggle('rotate');
// }
// END SIDEBAR TOOGLE


// ICON HOVER
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const menuItems = sidebar.querySelectorAll(".menu li a, .menu li button");

    // Create tooltip element
    const tooltip = document.createElement("div");
    tooltip.className = "sidebar-tooltip";
    document.body.appendChild(tooltip);

    menuItems.forEach(item => {
        const text = item.querySelector(".text")?.innerText;

        if (text) {
            item.addEventListener("mouseenter", () => {
                if (sidebar.classList.contains("collapsed")) {
                    tooltip.innerText = text;
                    const rect = item.getBoundingClientRect();
                    tooltip.style.top = rect.top + "px";
                    tooltip.style.left = (rect.right + 10) + "px";
                    tooltip.classList.add("show");
                }
            });

            item.addEventListener("mousemove", () => {
                if (sidebar.classList.contains("collapsed")) {
                    const rect = item.getBoundingClientRect();
                    tooltip.style.top = rect.top + "px";
                    tooltip.style.left = (rect.right + 10) + "px";
                }
            });

            item.addEventListener("mouseleave", () => {
                tooltip.classList.remove("show");
            });
        }
    });
});
// END ICON HOVER