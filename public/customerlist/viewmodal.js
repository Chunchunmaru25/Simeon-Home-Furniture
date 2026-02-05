const viewModal = document.getElementById("viewCustomerModal");

viewModal.addEventListener("show.bs.modal", function (event) {
    const btn = event.relatedTarget;

    const status = btn.dataset.status;
    const badge = document.getElementById("m-status-badge");

    document.getElementById("m-id").textContent = btn.dataset.id;
    document.getElementById("m-email").textContent = btn.dataset.email;
    document.getElementById("m-date").textContent = btn.dataset.date;
    document.getElementById("m-fullname").textContent =
        btn.dataset.firstname + " " + btn.dataset.lastname;

    badge.textContent = status;
    badge.className = "badge rounded-pill px-3 py-2 fw-semibold";

    if (status === "Active") badge.classList.add("bg-success");
    else if (status === "Suspended") badge.classList.add("bg-danger");
    else if (status === "On-leave") badge.classList.add("bg-warning");
    else badge.classList.add("bg-secondary");
});
