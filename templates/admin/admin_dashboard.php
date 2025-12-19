<?php
// Admin Dashboard Statistics and Charts
?>
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Properties</h5>
                <h2><?php echo count($properties); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2><?php echo count($users); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Total Bookings</h5>
                <h2><?php echo count($bookings); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Pending Bookings</h5>
                <h2><?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'pending')); ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Charts -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>User Growth (Monthly)</h5>
            </div>
            <div class="card-body">
                <canvas id="userGrowthChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Booking Trends (Monthly)</h5>
            </div>
            <div class="card-body">
                <canvas id="bookingTrendsChart"></canvas>
            </div>
        </div>
    </div>
</div>
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Popular Locations</h5>
            </div>
            <div class="card-body">
                <canvas id="locationChart" style="max-width: 300px; height: 200px;"></canvas>
            </div>
        </div>
    </div>
</div>