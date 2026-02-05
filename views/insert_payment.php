<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Entry</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container-fluid py-4" style="margin-left: 250px; width: calc(100% - 250px);">
        <div class="row">
            <div class="col-lg-12">
                <!-- Form Section -->
                <div class="form-container">
                    <h2 class="page-title">
                        <i class="bi bi-cash-coin me-2"></i> History Payments
                    </h2>

                    <?php if ($message): ?>
                        <div class="alert alert-info alert-dismissible fade show">
                            <?= $message ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <input type="hidden" name="id" value="<?= $editPayment['id'] ?? '' ?>">

                        <div class="row g-3" style="width: 350px;">
                            <!-- Loan ID -->
                            <label for="loan_id" class="form-label">Select Loan</label>
                            <!-- <select name="loan_id" class="form-select" required> -->
                            <select name="loan_id" id="loanSelect" class="form-select" required>

                                <option value="">Select Loan...</option>
                                <?php foreach ($loanList as $loan): ?>
                                    <option value="<?= $loan['id'] ?>"
                                        <?= (isset($editPayment['loan_id']) && $editPayment['loan_id'] == $loan['id']) ? 'selected' : '' ?>>
                                        Loan #<?= $loan['id'] ?> - $<?= number_format($loan['principal_amount']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>


                        <!-- EMI Dropdown -->
                        <?php
                        $emi_id = [];
                        $result = $conn->query("SELECT * FROM emi_schedule ORDER BY loan_id, emi_number");
                        while ($row = $result->fetch_assoc()) {
                            $emi_id[] = $row;
                        }
                        ?>

                        <select name="emi_id" class="form-select" required style="width: 350px;">
                            <option value="">Select EMI</option>
                            <?php foreach ($emi_id as $emi): ?>
                                <option value="<?= $emi['id'] ?>">
                                    Loan #<?= $emi['loan_id'] ?> - EMI #<?= $emi['emi_number'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <!-- Payment Date -->
                        <div class="col-md-6">
                            <label class="form-label">Payment Date</label>
                            <input type="date" name="payment_date" class="form-control"
                                value="<?= $editPayment['payment_date'] ?? '' ?>" required>
                        </div>

                        <!-- Amount Paid -->
                        <div class="col-md-6">
                            <label class="form-label">Amount Paid</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="amount_paid" class="form-control" placeholder="Enter amount paid"
                                    value="<?= $editPayment['amount_paid'] ?? '' ?>" required>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="">Select Payment Method</option>
                                <option value="Cash" <?= ($editPayment['payment_method'] ?? '') == 'Cash' ? 'selected' : '' ?>>Cash</option>
                                <option value="Bank Transfer" <?= ($editPayment['payment_method'] ?? '') == 'Bank Transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                                <option value="Money Payment" <?= ($editPayment['payment_method'] ?? '') == 'Money Payment' ? 'selected' : '' ?>>Money</option>
                                <option value="Mobile Payment" <?= ($editPayment['payment_method'] ?? '') == 'Mobile Payment' ? 'selected' : '' ?>>Mobile Payment</option>
                            </select>
                        </div>

                        <!-- Remarks -->
                        <div class="col-md-12">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2"
                                placeholder="Enter remarks..."><?= $editPayment['remarks'] ?? '' ?></textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="col-md-12 mt-3">
                            <!-- <button type="submit" name="submit" class="btn btn-primary me-2">
                                <i class="bi bi-save-fill me-1"></i>
                                <?= $editPayment ? 'Save Changes' : 'Add Payment' ?>
                            </button>
                            <?php if ($editPayment): ?>
                                <a href="?page=insert_payment" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Cancel
                                </a>
                            <?php endif; ?> -->


                            <button type="submit" name="submit" class="btn btn-primary me-2">
                                <?php
                                if ($editPayment) {
                                    echo "Save Changes";
                                } else {
                                    echo "Add Payment";
                                }
                                ?>
                            </button>

                            <?php if ($editPayment): ?>
                                <a href="?page=insert_payment" class="btn btn-outline-secondary">Cancel</a>
                            <?php endif; ?>

                        </div>
                    </form>
                </div>



                <!-- Payment Table -->
                <div class="table-container">
                    <h4 class="table-header">
                        <i class="bi bi-clock-history me-2"></i>Payment
                    </h4>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Loan</th>
                                    <th>EMI</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Remarks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                // 1. get emi_schedule all and then store in map [id => emi_number]
                                $emiMap = [];
                                $result = $conn->query("SELECT id, emi_number FROM emi_schedule");
                                while ($row = $result->fetch_assoc()) {
                                    $emiMap[$row['id']] = $row['emi_number'];
                                }
                                ?>

                                <?php foreach ($payments as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p['id']) ?></td>
                                        <td>Loan #<?= htmlspecialchars($p['loan_id']) ?></td>
                                        <td>
                                            <?php
                                            // ប្រសិនបើ emi_id មាន និងមានក្នុង map, បង្ហាញ emi_number បើទេ បង្ហាញ '-'
                                            if (!empty($p['emi_id']) && isset($emiMap[$p['emi_id']])) {
                                                echo 'EMI #' . htmlspecialchars($emiMap[$p['emi_id']]);
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($p['payment_date'])) ?></td>
                                        <td class="fw-bold">$<?= number_format($p['amount_paid'], 2) ?></td>
                                        <td><?= htmlspecialchars($p['payment_method'] ?: '-') ?></td>
                                        <td><?= htmlspecialchars($p['remarks'] ?: '-') ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="?page=insert_payment&edit=<?= htmlspecialchars($p['id']) ?>"
                                                    class="btn btn-sm btn-warning action-btn">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <a href="?page=insert_payment&delete=<?= htmlspecialchars($p['id']) ?>"
                                                    class="btn btn-sm btn-danger action-btn"
                                                    onclick="return confirm('Are you sure you want to delete this payment?');">
                                                    <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>