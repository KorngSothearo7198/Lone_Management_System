<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Loan Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>
    <div class="container-fluid" style="margin-left: 250px; width: calc(100% - 250px); padding: 20px;">

        <div class="dashboard-header" style="margin-top: 20dpx; margin-bottom: 20px;">
            <h1 class="h3 mb-0 text-gray-800">Loan Management Dashboard</h1>
        </div>

        <div class="row">
            <?php

            //  
            $stats = [ // declare array of stats 
                'total_customers' => $total_customers, 
                'total_loan_types' => $total_loan_types, 
                'total_approved_loans' => $total_approved_loans, 
                'total_principal_issued' => $total_principal_issued, 
                'total_paid_amount' => $total_paid_amount,
                'pending_emi' => $pending_emi, 
            ];
            ?>

            <!-- Loop through stats -->
            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card stat-card primary h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="stat-title">Total Customers</div>
                                <div class="stat-number mb-0"><?= number_format($stats['total_customers']) ?></div> 
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users stat-icon text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card stat-card info h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="stat-title">Total Loan Types</div>
                                <div class="stat-number mb-0"><?= number_format($stats['total_loan_types']) ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-list stat-icon text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card stat-card success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="stat-title">Total Approved Loans</div>
                                <div class="stat-number mb-0"><?= number_format($stats['total_approved_loans']) ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle stat-icon text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card stat-card warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="stat-title">Total loan amount</div>
                                <div class="stat-number mb-0">$<?= number_format($stats['total_principal_issued']) ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign stat-icon text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card stat-card secondary h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="stat-title">Total amount paid</div>
                                <div class="stat-number mb-0">$<?= number_format($stats['total_paid_amount']) ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hand-holding-usd stat-icon text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card stat-card danger h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="stat-title">Unpaid money</div>
                                <div class="stat-number mb-0">$<?= number_format($stats['pending_emi']) ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle stat-icon text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Payments and Upcoming EMIs Row -->
        <div class="row">
            <!-- Recent Payments -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-history me-2"></i>Recent Payments
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>loan id</th>
                                        <th>EMI id</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php foreach ($recentPayments as $payment): ?>
                                        <tr>
                                            <td><?= $payment['loan_id'] ?></td>
                                            <td><?= $payment['emi_id'] ?></td>
                                            <td><?= $payment['payment_date'] ?></td>
                                            <td>$<?= number_format($payment['amount_paid'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming/Late EMIs -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-danger">
                            <i class="fas fa-calendar-alt me-2"></i>Unpaid / Due EMIs (Upcoming / Late)
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead class="table-danger sticky-top align-middle text-center ">
                                    <tr>
                                        <th>Loan ID</th>
                                        <th>EMI ID</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($upcomingEMIs as $emi): ?>
                                        <tr>
                                            <td><?= $emi['loan_id'] ?></td>
                                            <td><?= $emi['emi_id'] ?></td>
                                            <td><?= $emi['due_date'] ?></td>
                                            <td style="color:red;"><?= $emi['status'] ?></td>

                                            <!-- <td><?= $emi['status'] ?></td> -->
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Charts -->
        <div class="row">
            <!-- Pie Chart -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header">
                        <h6 class="font-weight-bold text-primary">Loan Status Breakdown</h6>

                    </div>
                    <div class="card-body"> 
                        <!--create pie chart loanStatusChart  -->
                        <canvas id="loanStatusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Line Chart -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header">
                        <h6 class="font-weight-bold text-success">Monthly Payment Summary</h6>

                    </div>
                    
                    <div class="card-body">
                        <!-- create line chart monthlyPaymentChart -->
                        <canvas id="monthlyPaymentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Chart.js Setup -->
    <script>
        const loanstatusChart = document.getElementById('loanStatusChart').getContext('2d');
        const monthlypaymentChart = document.getElementById('monthlyPaymentChart').getContext('2d');

        const loanStatusChart = new Chart(loanstatusChart, {
            type: 'pie',
            data: {
                labels: <?= json_encode($loanStatusLabels) ?>,
                datasets: [{
                    data: <?= json_encode($loanStatusData) ?>,
                    backgroundColor: <?= json_encode($loanStatusBgColors) ?>
                }]
            }
        });

        const monthlyPaymentChart = new Chart(monthlypaymentChart, {
            type: 'line',
            data: {
                labels: [
                    'January', 'February', 'March', 'April', 'May', 'June',
                    'July', 'August', 'September', 'October', 'November', 'December'
                ],

                label: 'Amount Paid ($)',
                datasets: [{
                    label: 'Amount pay ($)',
                    data: <?= json_encode(array_values($monthlyPaymentsData)) ?>,
                    fill: true,
                    borderColor: '#4e73df',
                    tension: 0.3
                }]
            }
        });
    </script>
</body>

</html>