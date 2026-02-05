
<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8" />
    <title>EMI Schedule & Payment History</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <div class="container py-4" style="margin-left: 250px;">
        <h1 class="mb-4">EMI Schedule & Payment History</h1>

        <!-- Customer selection form -->
        <form method="GET" action="" class="mb-4" style="max-width: 420px;">
            <input type="hidden" name="page" value="emlschedule" />
            <label for="customer_id" class="form-label fw-semibold">Select Customer</label>
            <select name="customer_id" id="customer_id" class="form-select" onchange="this.form.submit()" required>
                <option value="">Select Customer</option>
                <?php foreach ($customerList as $customer): ?>
                    <option value="<?= $customer['id'] ?>" <?= ($selectedCustomerId == $customer['id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($customer['full_name']) ?>

                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- Payment History Button (only show if customer selected and payments exist) -->
        <?php if ($selectedCustomerId && !empty($payments)): ?>
            <div class="mb-4 text-start">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal">
                    <i class="fas fa-history me-2"></i>View Payment History
                </button>
            </div>
        <?php endif; ?>

        <!-- EMI Schedule Table for selected customer's loans -->
        <?php if (!empty($loans)): ?>
            <?php foreach ($loans as $loan): ?>
                <h5>Loan #<?= htmlspecialchars($loan['id']) ?> - Original amount: $<?= number_format($loan['principal_amount'], 2) ?></h5>
                <div class="table-responsive mb-5" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light sticky-top">
                            <tr style="background-color: #f1f5f9;">
                                <th>EMI No</th>
                                <th>Due Date</th>
                                <th>Principal Component</th>
                                <th>Interest Component</th>
                                <th>Total EMI</th>
                                <th>Status</th>
                                <th>Paid Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($emiSchedules[$loan['id']])): ?>
                                <?php foreach ($emiSchedules[$loan['id']] as $emi): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($emi['emi_number']) ?></td>
                                        <td><?= htmlspecialchars($emi['due_date']) ?></td>
                                        <td>$<?= number_format($emi['principal_component'], 2) ?></td>
                                        <td>$<?= number_format($emi['interest_component'], 2) ?></td>
                                        <td>$<?= number_format($emi['total_emi'], 2) ?></td>
                                        <td><?= htmlspecialchars($emi['status']) ?></td>
                                        <td><?= htmlspecialchars($emi['paid_date'] ?: '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No EMI schedule found for this loan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php elseif ($selectedCustomerId): ?>
            <p>No loans found for this customer.</p>
        <?php endif; ?>

        
        <!-- Payment History Modal -->
        <div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="paymentHistoryModalLabel">
                            <i class="fas fa-history me-2"></i>Payment History
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?php if (!empty($payments)): ?>
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <!-- <th>Loan ID</th>
                                        <th>EMI ID</th> -->
                                        <th>Payment Date</th>
                                        <th>Amount Paid</th>
                                        <th>Method</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $inx = 1;
                                    $count = count($payments);
                                    $i = 0; // Start at zero to show all payments
                                    while ($i < $count):
                                        $p = $payments[$i];
                                    ?>
                                        <tr>
                                            <td><?= $inx ?></td>
                                            <!-- <td><?= htmlspecialchars($p['loan_id']) ?></td>
                                            <td><?= htmlspecialchars($p['emi_id']) ?></td> -->
                                            <td><?= htmlspecialchars($p['payment_date']) ?></td>
                                            <td>$<?= number_format($p['amount_paid'], 2) ?></td>
                                            <td><?= htmlspecialchars($p['payment_method']) ?></td>
                                            <td><?= htmlspecialchars($p['remarks']) ?></td>
                                        </tr>
                                    <?php
                                        $inx++;
                                        $i++;
                                    endwhile;
                                    ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-warning text-center">
                                <i class="fas fa-info-circle me-2"></i>No payment history available for this customer.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Optional: include FontAwesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>