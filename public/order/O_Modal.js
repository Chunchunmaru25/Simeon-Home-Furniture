
    document.addEventListener("DOMContentLoaded", function() {

        let currentOrderId = null;

        document.querySelectorAll(".open-order-details").forEach(btn => {
            btn.addEventListener("click", function() {
                currentOrderId = this.dataset.id;
                console.log("Identifier ID:", currentOrderId);
            });
        });

        const steps = document.querySelectorAll(".step");
        const statusText = document.getElementById("modalStatusText");
        const alertBox = document.getElementById("statusSuccessAlert");

        document.querySelectorAll(".change-status").forEach(item => {
            item.addEventListener("click", function() {

                let stepNumber = parseInt(this.dataset.step);

                steps.forEach(step => {
                    let stepVal = parseInt(step.dataset.step);

                    step.classList.remove("active", "completed");

                    if (stepVal < stepNumber) {
                        step.classList.add("completed");
                    }
                    if (stepVal === stepNumber) {
                        step.classList.add("active");
                    }
                });

                statusText.innerText = this.innerText;

                alertBox.classList.remove("d-none");
                setTimeout(() => {
                    alertBox.classList.add("d-none");
                }, 2000);

                console.log("Updated ID:", currentOrderId);
                console.log("New Step:", stepNumber);
            });
        });

    });
