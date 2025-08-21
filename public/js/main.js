// SCROLL TO TOP
const backToTop = document.getElementById("backToTop");

window.addEventListener("scroll", () => {
    if (window.scrollY > 300) {
        backToTop.classList.add("show");
    } else {
        backToTop.classList.remove("show");
    }
});

backToTop.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});


// ACTIVE MENU
document.querySelectorAll(".main-menu li a").forEach(link => {
    link.addEventListener("click", function () {
        document.querySelectorAll(".main-menu li").forEach(li => li.classList.remove(
            "active-menu"));
        this.parentElement.classList.add("active-menu");
    });
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".main-menu ul.sub-menu li.active-menu").forEach(subLi => {
        const parentLi = subLi.closest("ul.sub-menu")?.closest("li");
        if (parentLi) {
            parentLi.classList.add("active-menu");
        }
    });
});