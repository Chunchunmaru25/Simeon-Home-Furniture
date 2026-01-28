const viewModal = document.getElementById("viewCustomerModal");

viewModal.addEventListener("show.bs.modal", function (event) {
    const button = event.relatedTarget;

    document.getElementById("m-id").textContent =
        button.getAttribute("data-id");
    document.getElementById("m-firstname").textContent =
        button.getAttribute("data-firstname");
    document.getElementById("m-lastname").textContent =
        button.getAttribute("data-lastname");
    document.getElementById("m-email").textContent =
        button.getAttribute("data-email") ?? "-";
    document.getElementById("m-date").textContent =
        button.getAttribute("data-date");
    document.getElementById("m-status").textContent =
        button.getAttribute("data-status");
});
