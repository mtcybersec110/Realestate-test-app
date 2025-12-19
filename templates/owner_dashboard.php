<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4">Owner Dashboard</h1>
    <?php if (isset($_GET['generated']) && $_GET['generated'] > 0): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Successfully generated <?php echo $_GET['generated']; ?> rent invoices!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="row">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($properties); ?></h5>
                    <p class="card-text">Properties</p>
                    <a href="index.php?page=add_property" class="btn btn-primary">Add Property</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($tenants); ?></h5>
                    <p class="card-text">Tenants</p>
                    <a href="index.php?page=tenants" class="btn btn-primary">Manage Tenants</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($maintenance); ?></h5>
                    <p class="card-text">Maintenance Requests</p>
                    <a href="index.php?page=maintenance" class="btn btn-primary">View Requests</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($invoices); ?></h5>
                    <p class="card-text">Invoices</p>
                    <a href="index.php?page=my_invoices" class="btn btn-primary">View Invoices</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Financial Actions</h5>
                    <form method="POST" action="index.php?page=generate_rent_invoices" class="d-inline">
                        <button type="submit" class="btn btn-success">Generate Rent Invoices for All Tenants</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($properties); ?></h5>
                    <p class="card-text">Properties</p>
                    <a href="index.php?page=add_property" class="btn btn-primary">Add Property</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($tenants); ?></h5>
                    <p class="card-text">Tenants</p>
                    <a href="index.php?page=tenants" class="btn btn-primary">Manage Tenants</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($maintenance); ?></h5>
                    <p class="card-text">Maintenance Requests</p>
                    <a href="index.php?page=maintenance" class="btn btn-primary">View Requests</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><?php echo count($invoices); ?></h5>
                    <p class="card-text">Invoices</p>
                    <a href="index.php?page=my_invoices" class="btn btn-primary">View Invoices</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-6">
            <h3>Recent Properties</h3>
            <ul class="list-group">
                <?php foreach (array_slice($properties, 0, 5) as $property): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo htmlspecialchars($property['title']); ?>
                        <a href="index.php?page=property&id=<?php echo $property['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-6">
            <h3>Recent Maintenance</h3>
            <ul class="list-group">
                <?php foreach (array_slice($maintenance, 0, 5) as $req): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo htmlspecialchars(substr($req['description'], 0, 30)) . '...'; ?>
                        <span class="badge bg-<?php echo $req['status'] == 'completed' ? 'success' : 'warning'; ?>"><?php echo ucfirst($req['status']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>