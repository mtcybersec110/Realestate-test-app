<?php
// Admin Invoices Section
if ($userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')):
?>
<div id="invoices-section" class="admin-section" style="display: none;">
    <h2>Manage Invoices</h2>
    <button class="btn btn-primary mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#addInvoiceForm" aria-expanded="false" aria-controls="addInvoiceForm">
        Add Manual Invoice
    </button>
    <div class="collapse mb-3" id="addInvoiceForm">
        <div class="card card-body">
            <form method="POST" action="index.php?page=add_invoice">
                <div class="row">
                    <div class="col-md-3">
                        <label for="user_id" class="form-label">User</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="">Select User</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['username']); ?> (<?php echo htmlspecialchars($u['email']); ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="notes" class="form-label">Notes</label>
                        <input type="text" name="notes" id="notes" class="form-control" placeholder="Optional notes">
                    </div>
                </div>
                <button type="submit" class="btn btn-success mt-2">Add Invoice</button>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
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
                        <td><?php echo htmlspecialchars($invoice['username']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['property_title'] ?? 'Manual'); ?></td>
                        <td>$<?php echo number_format($invoice['amount'], 2); ?></td>
                        <td>
                            <form method="POST" action="index.php?page=update_invoice_status" style="display: inline;">
                                <input type="hidden" name="invoice_id" value="<?php echo $invoice['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                    <option value="pending" <?php echo $invoice['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="paid" <?php echo $invoice['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                    <option value="overdue" <?php echo $invoice['status'] == 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                                </select>
                            </form>
                        </td>
                        <td><?php echo $invoice['due_date'] ? date('Y-m-d', strtotime($invoice['due_date'])) : 'N/A'; ?></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="alert('Invoice details: <?php echo htmlspecialchars($invoice['notes'] ?? 'No notes'); ?>')">View</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>