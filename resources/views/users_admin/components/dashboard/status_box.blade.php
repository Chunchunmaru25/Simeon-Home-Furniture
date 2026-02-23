<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="w-full ">
    <div class="flex flex-wrap gap-6 w-full">

        <!-- Card -->
        <div class="flex-1 min-w-[300px] bg-white p-6 rounded-2xl shadow-md flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-lg">📦 Orders Overview</h2>
                <button class="text-sm bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition">
                    View All
                </button>
            </div>
            <div class="h-64 w-full">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>

        <div class="flex-1 min-w-[300px] bg-white p-6 rounded-2xl shadow-md flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-lg">📅 Sales by Time (Now)</h2>
                <button class="text-sm bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition">
                    View All
                </button>
            </div>
            <div class="h-64 w-full">
                <canvas id="salesTimeChart"></canvas>
            </div>

            <div class="mt-4 text-sm font-medium" id="salesComparison"></div>
        </div>
    </div>

    <script>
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
                    animation: false,

                    onClick: (event, elements) => {
                        if (elements.length > 0) {
                            const index = elements[0].index;
                            const label = chart.data.labels[index];
                            const value = chart.data.datasets[0].data[index];

                            // alert(`You clicked:\n${label} = ${value}`);
                            window.location.href = `/orders?status=${label}`;
                        }
                    }
                }
            });

            return chart;
        }

        createChart(
            "ordersChart",
            "doughnut",
            ["Total", "Completed", "Pending", "Cancelled", "Refunded"],
            [1200, 950, 150, 70, 30]
        );

        const salesData = [1200, 950, 3000, 8500, 7800];

        createChart(
            "salesTimeChart",
            "bar",
            ["Today", "Yesterday", "This Week", "This Month", "Last Month"],
            salesData
        );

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
    </script>

</body>

</html>
