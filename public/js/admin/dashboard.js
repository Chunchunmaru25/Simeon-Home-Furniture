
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

// STATUS_BOX DASHBOARD /* TEST CHANGE */

document.addEventListener("DOMContentLoaded", function () {
     /*orderChart Legend */
        
    function generateLegend(chart, containerId) {
        const legendContainer = document.getElementById(containerId);
        legendContainer.innerHTML = ''; // clear previous legend

        const data = chart.data;
        const dataset = data.datasets[0];
        const total = dataset.data.reduce((a, b) => a + b, 0);

        data.labels.forEach((label, i) => {
            const value = dataset.data[i];
            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;

            const item = document.createElement('div');
            item.className = "flex items-center gap-2 text-xs whitespace-nowrap";

            const colorBox = document.createElement('span');
            colorBox.style.backgroundColor = dataset.backgroundColor[i];
            colorBox.style.width = '10px';
            colorBox.style.height = '10px';
            colorBox.style.minWidth = '10px';
            colorBox.style.display = 'inline-block';
            colorBox.style.borderRadius = '3px';
            colorBox.style.flexShrink = '0';

            const text = document.createElement('span');
            text.innerText = `${label} → ${value} (${percentage}%)`;

            item.appendChild(colorBox);
            item.appendChild(text);

            legendContainer.appendChild(item);
        });
    }

     /*Create Chart */
        function createChart(id, type, labels, dataValues) {

            const ctx = document.getElementById(id).getContext('2d');

            const chart = new Chart(ctx, {
                type: type,
                data: {
                    labels: labels,
                    datasets: [{
                        data: dataValues,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: type === 'line',
                        backgroundColor: [
                            "#3b82f6",
                            "#10b981",
                            "#f59e0b",
                            "#ef4444",
                            "#8b5cf6"
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    resizeDelay: 0,
                    animation: false,

                    plugins: {
                        legend: {
                            display: type !== "doughnut", // hide legend for doughnut
                            position: "bottom",
                            labels: {
                                font: {
                                    size: 11
                                },
                                boxWidth: 10,
                                boxHeight: 10
                            }
                        }
                    },

                    scales: type === "doughnut" ? {} : {
                        x: {
                            ticks: {
                                font: { size: 10 }
                            },
                            grid: {
                                display: true
                            }
                        },
                        y: {
                            ticks: {
                                font: { size: 10 }
                            },
                            grid: {
                                display: true
                            },
                            beginAtZero: true
                        }
                    },

                    onClick: (event, elements) => {
                        if (elements.length > 0) {
                            const index = elements[0].index;
                            const label = chart.data.labels[index];
                            window.location.href = `/orders?status=${label}`;
                        }
                    }
                }
            });

            return chart;
        }

        const ordersChart = createChart(
            "ordersChart",
            "doughnut",
            ["Completed", "Processing", "Pending", "Cancelled"],
            [950, 150, 70, 30]
        );
        // Generate legend
        generateLegend(ordersChart, "ordersLegend");

        const salesData = [1200, 950, 3000, 8500, 7800];

        createChart(
            "salesTimeChart",
            "bar",
            ["Today", "Yesterday", "This Week", "This Month", "Last Month"],
            salesData
        );
        

        const insightsCtx = document.getElementById("insightsChart").getContext("2d");

        new Chart(insightsCtx, {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [
                    {
                        label: "Active Users",
                        data: [120, 150, 180, 170, 210, 250, 354, 223, 154, 345,346, 575, 645],
                        borderColor: "#3b82f6",
                        backgroundColor: "transparent",
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: "New Users",
                        data: [80, 110, 140, 130, 160, 190, 123, 146, 135, 254, 345, 541],
                        borderColor: "#10b981",
                        backgroundColor: "transparent",
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: "Guest Users",
                        data: [200, 230, 260, 240, 300, 350, 544, 245, 213, 541, 356, 356],
                        borderColor: "#f59e0b",
                        backgroundColor: "transparent",
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                    legend: {
                        display: true,
                        position: "bottom",
                        labels: {
                                font: {
                                    size: 11
                                },
                                boxWidth: 10,   // width of color box
                                boxHeight: 10,  // height (important for line charts)
                            }
                    }
                },
                scales: {
                     x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const today = salesData[0];
        const yesterday = salesData[1];

        const difference = today - yesterday;
        const percent = ((difference / yesterday) * 100).toFixed(1);

        const comparisonEl = document.getElementById("salesComparison");

        if (difference > 0) {
            comparisonEl.innerHTML =
                `<span class="text-green-600">▲ Increased by ${percent}% compared to yesterday</span>`;
        } else if (difference < 0) {
            comparisonEl.innerHTML =
                `<span class="text-red-600">▼ Decreased by ${Math.abs(percent)}% compared to yesterday</span>`;
        } else {
            comparisonEl.innerHTML =
                `<span class="text-gray-600">No change compared to yesterday</span>`;
        }


});