<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Loan Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="loan-container">
        <div class="loan-header" style="margin-top: 20dpx; margin-bottom: 20px; background-color: white">
            <h1>Loan Management</h1>
            <!-- <p>Manage all loan applications</p> -->
        </div>

        <!-- Form -->
        <form method="POST" style="margin-top: 10px;">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="customer_id">Customer</label>
                    <select name="customer_id" id="customer_id" class="form-select" required>
                        <option value="">Select Customer</option>
                        <?php foreach ($customerList as $customer): ?>
                            <option value="<?= htmlspecialchars($customer['id']) ?>"
                                <?= (isset($loan['customer_id']) && $loan['customer_id'] == $customer['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($customer['full_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Loan Type</label>
                    <select name="loan_type_id" class="form-select" required>
                        <option value="">Select Type</option>
                        <?php foreach ($loan_types as $type): ?>
                            <option value="<?= $type['id'] ?>"
                                <?= (isset($loan['loan_type_id']) && $loan['loan_type_id'] == $type['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($type['name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Amount ($)</label>
                    <input type="number" name="amount" step="0.01" class="form-control"
                        value="<?= htmlspecialchars($loan['principal_amount'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Interest Rate (%)</label>
                    <input type="number" name="interest_rate" step="0.01" class="form-control"
                        value="<?= htmlspecialchars($loan['interest_rate'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Term (months)</label>
                    <input type="number" name="term_months" class="form-control"
                        value="<?= htmlspecialchars($loan['term_months'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="" disabled <?= empty($loan['status']) ? 'selected' : '' ?>>Select Status</option>
                        <?php
                        $statuses = ['Pending', 'Approved', 'Rejected', 'In Review'];
                        foreach ($statuses as $status): ?>
                            <option value="<?= $status ?>"
                                <?= (isset($loan['status']) && $loan['status'] === $status) ? 'selected' : '' ?>>
                                <?= $status ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control"
                        value="<?= htmlspecialchars($loan['start_date'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control"
                        value="<?= htmlspecialchars($loan['end_date'] ?? '') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Purpose</label>
                    <textarea name="purpose" class="form-control" rows="2"><?= htmlspecialchars($loan['purpose'] ?? '') ?></textarea>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 mb-3">
                    <button type="submit"
                        name="<?= isset($loan['id']) ? 'update_loan' : 'create_loan_bro' ?>"
                        class="btn btn-primary">
                        <i class="fas fa-check me-1"></i>
                        <?= isset($loan['id']) ? 'Update Loan' : 'Create Loan' ?>
                    </button>

                    <!-- Button to trigger modal -->
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#loanTypeModal">
                        <i class="fas fa-plus me-1"></i> Add Loan Type
                    </button>
                </div>

            </div>
        </form>









        <div class="table-responsive-scroll">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light sticky-header">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Loan Type</th>
                        <th>Amount</th>
                        <th>Interest</th>
                        <th>Term</th>
                        <th>Status</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <!-- <tbody>
                <?php if (count($loans) > 0): ?>
                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td><?= $loan['id'] ?></td>
                            <td><?= htmlspecialchars($loan['customer_id']) ?></td>
                            <td><?= htmlspecialchars($loan['loan_type_id']) ?></td>

                            <td>$<?= htmlspecialchars($loan['principal_amount']) ?></td>
                            <td><?= htmlspecialchars($loan['interest_rate']) ?>%</td>
                            <td><?= $loan['term_months'] ?></td>
                            <td><?= $loan['status'] ?></td>
                            <td><?= $loan['start_date'] ?></td>
                            <td><?= $loan['end_date'] ?></td>
                            <td>
                                <a href="Navigation.php?page=loans&action=delete&delete=<?= $loan['id'] ?>" onclick="return confirm('Delete loan?')" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted">No loans found.</td>
                    </tr>
                <?php endif ?>
            </tbody> -->

                <tbody>
                    <?php
                    if (!empty($loans)) {
                        $i = 0;
                        while ($i < count($loans)) {
                            $loan = $loans[$i];
                    ?>
                            <tr>
                                <td><?= $loan['id'] ?></td>
                                <td><?= htmlspecialchars($customerMap[$loan['customer_id']] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($loanTypeMap[$loan['loan_type_id']] ?? 'N/A') ?></td>
                                <td>$<?= number_format($loan['principal_amount'], 2) ?></td>
                                <td><?= htmlspecialchars($loan['interest_rate']) ?>%</td>
                                <td><?= htmlspecialchars($loan['term_months']) ?> months</td>
                                <td><?= htmlspecialchars($loan['status']) ?></td>
                                <td><?= htmlspecialchars($loan['start_date']) ?></td>
                                <td><?= htmlspecialchars($loan['end_date']) ?></td>
                                <td>
                                    <a href="Navigation.php?page=loans&action=delete&delete=<?= $loan['id'] ?>" onclick="return confirm('You Want to Delete loan bro?')" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <a href="Navigation.php?page=loans&action=update&id=<?= $loan['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php
                            $i++;
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted">No loans found.</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>



            </table>
        </div>








        <!-- Bootstrap Modal -->
        <div class="modal fade" id="loanTypeModal" tabindex="-1" aria-labelledby="loanTypeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="loanTypeModalLabel">Add New Loan Type</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body row g-3">
                            <div class="col-md-4">
                                <input type="text" name="loan_type_name" class="form-control" placeholder="Loan Type Name" required>
                            </div>

                            <div class="col-md-4">
                                <select name="interest_type" class="form-control" required>
                                    <option value="" disabled selected>Select Interest Type</option>
                                    <option value="Fixed">Fixed</option>
                                    <option value="Variable">Variable</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <input type="number" step="0.01" name="interest_rate" class="form-control" placeholder="Interest Rate (%)" required>
                            </div>

                            <div class="col-md-12">
                                <textarea name="description" class="form-control" rows="2" placeholder="Loan Description..."></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" name="add_loan_type" class="btn btn-success">
                                <i class="fas fa-plus me-1"></i> Add Loan Type
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>



    <script>
        function toggleLoanTypeForm() {
            var formSection = document.getElementById("loanTypeFormSection");
            formSection.style.display = (formSection.style.display === "none") ? "block" : "none";
        }
    </script>
</body>

</html>