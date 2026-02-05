<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <title>EMI Schedule & Payment History</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS (for modal) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css" />

</head>

<body>

    <div class="main-content py-4">
        <!-- Header Section -->
        <div class=" mb-5">
            <h1 class="header-title">EMI Schedule</h1>
            <p class="header-subtitle">EMI Schedule & Payment History</p>
        </div>


        <form method="GET" action="Navigation.php" class="mb-4" style="max-width: 420px;">
            <input type="hidden" name="page" value="EmlSchedule" />

            <div class="mb-3">
                <label for="customer_id" class="form-label fw-semibold">Search Customer</label>
                <select name="customer_id" id="customer_id" class="form-select" onchange="this.form.submit()" required>
                    <option value="" selected>Select Customer</option>
                    <?php foreach ($customerList as $customer): ?>
                        <option value="<?= $customer['id'] ?>" <?= ($selectedCustomerId == $customer['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($customer['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Button to open modal -->
            <!-- Payment History Button (only if customer selected and has payments) -->
            <!-- <?php if ($selectedCustomerId && !empty($payments)): ?>

                <pre>
<?php print_r($payments); ?>
</pre>

                <div class="mb-3 text-end">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal">
                        <i class="fas fa-history me-2"></i>View Payment History
                    </button>
                </div>
            <?php endif; ?> -->


            <?php if (true): ?>
                <div class="mb-3 text-end">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal">
                        <i class="fas fa-history me-2"></i>History Payments
                    </button>
                </div>
            <?php endif; ?>
        </form>


        <!-- table customer wher search -->


        <!-- EMI Schedule Table -->
        <div class="card mb-5 mt-5">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt me-2"></i>(EMI Schedule)</span>
                <button class="btn btn-light btn-sm no-print" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>Print
                </button>
            </div>

            <?php if (!empty($loans)): ?>
                <div class="card mt-4">
                    <div class="card-body">
                        <?php foreach ($loans as $loan): ?>
                            <h5>Loan #<?= htmlspecialchars($loan['id']) ?> - Amount Bro: $<?= number_format($loan['principal_amount'], 2) ?></h5>
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-bordered table-hover align-middle mb-4">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th scope="col">EMI No</th>
                                            <th scope="col">Due Date</th>
                                            <th scope="col">Amount at month</th>
                                            <th scope="col">Interest</th>
                                            <th scope="col">Total EMI</th>
                                            <th scope="col">Status</th>
                                            <!-- <th scope="col">Paid Date</th> -->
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
                                                    <!-- <td><?= htmlspecialchars($emi['paid_date'] ?: '-') ?></td> -->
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
                    </div>
                </div>
            <?php elseif ($selectedCustomerId): ?>
                <p>No loan/EMI data found for this customer.</p>
            <?php endif; ?>
        </div>






        <!-- Payment History -->


        <!-- Modal: Payment History -->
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
                                        <th>Loan ID</th>
                                        <th>EMI ID</th>
                                        <th>Payment Date</th>
                                        <th>Amount Paid</th>
                                        <th>Method</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $index = 1; // create index
                                    $i = 1;
                                    $count = count($payments);
                                    while ($i < $count):
                                        $p = $payments[$i];
                                    ?>
                                        <tr>
                                            <td><?= $index ?></td>
                                            <td><?= $p['loan_id'] ?></td>
                                            <td><?= $p['emi_id'] ?></td>
                                            <td><?= $p['payment_date'] ?></td>
                                            <td>$<?= number_format($p['amount_paid'], 2) ?></td>
                                            <td><?= htmlspecialchars($p['payment_method']) ?></td>
                                            <td><?= htmlspecialchars($p['remarks']) ?></td>
                                        </tr>
                                    <?php
                                        $index++;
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


    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Khmer Font -->
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600&display=swap" rel="stylesheet">
</body>

</html>