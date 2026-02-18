@include('users_admin.components.dashboard.status_box')
@include('users_admin.components.dashboard.sum_table')

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Order Status Chart
    new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: {
            labels: ['Processing', 'In Transit', 'Delivered', 'Canceled'],
            datasets: [{
                label: 'Orders',
                data: [
                    {{ $processing }},
                    {{ $inTransit }},
                    {{ $delivered }},
                    {{ $canceled }}
                ],
                backgroundColor: ['#60a5fa', '#34d399', '#10b981', '#ef4444']
            }]
        }
    });
</script>
@endpush