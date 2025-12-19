<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4">Reports & Analytics</h1>
    <div class="row">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $totalProperties; ?></h5>
                    <p class="card-text">Total Properties</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $totalTenants; ?></h5>
                    <p class="card-text">Total Tenants</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">$<?php echo number_format($totalRevenue, 2); ?></h5>
                    <p class="card-text">Total Revenue</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $paidInvoices; ?>/<?php echo $totalInvoices; ?></h5>
                    <p class="card-text">Paid Invoices</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-6">
            <canvas id="revenueChart"></canvas>
        </div>
        <div class="col-md-6">
            <canvas id="maintenanceChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'pie',
    data: {
        labels: ['Paid', 'Unpaid'],
        datasets: [{
            data: [<?php echo $paidInvoices; ?>, <?php echo $totalInvoices - $paidInvoices; ?>],
            backgroundColor: ['#28a745', '#dc3545']
        }]
    }
});

const maintenanceCtx = document.getElementById('maintenanceChart').getContext('2d');
new Chart(maintenanceCtx, {
    type: 'bar',
    data: {
        labels: ['Maintenance Requests'],
        datasets: [{
            label: 'Count',
            data: [<?php echo $totalMaintenance; ?>],
            backgroundColor: '#ffc107'
        }]
    }
});
</script>

<?php include 'footer.php'; ?>