<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4">My Invoices</h1>
    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Payment successful! Your invoice has been marked as paid.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Property</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?php echo $invoice['id']; ?></td>
                        <td><?php echo htmlspecialchars($invoice['property_title'] ?? 'N/A'); ?></td>
                        <td>$<?php echo number_format($invoice['amount'], 2); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $invoice['status'] == 'paid' ? 'success' : ($invoice['status'] == 'overdue' ? 'danger' : 'warning'); ?>">
                                <?php echo ucfirst($invoice['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $invoice['due_date'] ? date('Y-m-d', strtotime($invoice['due_date'])) : 'N/A'; ?></td>
                        <td>
                            <?php if ($invoice['status'] !== 'paid'): ?>
                                <button class="btn btn-primary btn-sm" onclick="payInvoice(<?php echo $invoice['id']; ?>)">Pay Now</button>
                            <?php endif; ?>
                            <button class="btn btn-info btn-sm" onclick="viewInvoice(<?php echo $invoice['id']; ?>)">View</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
function payInvoice(invoiceId) {
    // Create Stripe Checkout Session via AJAX or redirect
    fetch('index.php?page=create_checkout_session&invoice_id=' + invoiceId)
        .then(response => response.json())
        .then(data => {
            if (data.id) {
                const stripe = Stripe('<?php echo getenv("STRIPE_PUBLISHABLE_KEY"); ?>');
                stripe.redirectToCheckout({ sessionId: data.id });
            } else {
                alert('Error creating payment session');
            }
        });
}

function viewInvoice(invoiceId) {
    alert('Invoice details for ID: ' + invoiceId);
}
</script>

<?php include 'footer.php'; ?>