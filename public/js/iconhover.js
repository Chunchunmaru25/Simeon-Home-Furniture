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
