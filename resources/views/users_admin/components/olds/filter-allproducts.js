document.addEventListener("DOMContentLoaded", () => {
    const toggleBtn = document.getElementById("toggleFilter");
    const dropdown = document.getElementById("filterDropdown");
    const arrow = toggleBtn.querySelector(".arrow");

    toggleBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdown.classList.toggle("show");

        arrow.style.transform = dropdown.classList.contains("show") ?
            "rotate(180deg)" :
            "rotate(0deg)";
    });

    document.addEventListener("click", (e) => {
        if (!dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
            dropdown.classList.remove("show");
            arrow.style.transform = "rotate(0deg)";
        }
    });

    document.querySelectorAll(".filter-options").forEach(group => {
        const isMultiple = group.classList.contains("MultipleSelect");
        group.querySelectorAll("button").forEach(btn => {
            btn.addEventListener("click", () => {
                if (isMultiple) {
                    btn.classList.toggle("active");
                    const dataAttr = Object.keys(btn.dataset)[
                        0];
                    const allValue = 'all';
                    if (btn.dataset[dataAttr] === allValue) {
                        if (btn.classList.contains("active")) {
                            group.querySelectorAll("button").forEach(b => {
                                if (b !== btn) b.classList.remove("active");
                            });
                        }
                    } else {
                        const allBtn = group.querySelector(
                            `button[data-${dataAttr}="${allValue}"]`);
                        if (allBtn) allBtn.classList.remove("active");
                    }
                } else {
                    group.querySelectorAll("button").forEach(b => b.classList
                        .remove("active"));
                    btn.classList.add("active");
                }
            });
        });
    });

    document.querySelector(".apply-filter-btn").addEventListener("click", () => {

    });
});