<?php


include('database/database.php');


$countCus = "SELECT COUNT(*) as total_customers FROM customers";
$resCustomers = $conn->query($countCus);


// $total_customers = 0; // start with 0

// If query successful
if ($resCustomers) {
    // Get the first row as associative array
    $row = $resCustomers->fetch_assoc();
    
    // Get the value from column total_customers
    $total_customers = $row['total_customers'];
}

//  total loan types
$sqlLoanTypes = "SELECT COUNT(*) as total_loan_types FROM loan_types";
$resLoanTypes = $conn->query($sqlLoanTypes);
$total_loan_types = 0; // start with 0 if no data

// If query successful
if ($resLoanTypes) {
    // Get the first row as associative array
    $row = $resLoanTypes->fetch_assoc();

    // Get the value from field "total_loan_types"
    $total_loan_types = $row['total_loan_types'];
}


//  total approved loans
$sqlApprovedLoans = "SELECT COUNT(*) as total_approved_loans FROM loans WHERE status = 'Approved'";
$resApprovedLoans = $conn->query($sqlApprovedLoans);
$total_approved_loans = 0; // set initial value to 0

if ($resApprovedLoans) {
    $row = $resApprovedLoans->fetch_assoc();
    $total_approved_loans = $row['total_approved_loans'];
}

//  sum of approved principal amounts
$sqlprincipal_amount = "SELECT SUM(principal_amount) as total_principal_issued FROM loans WHERE status = 'Approved'";
$resPrincipalIssued = $conn->query($sqlprincipal_amount);
$total_principal_issued = 0; // set initial value to 0

if ($resPrincipalIssued) {
    $row = $resPrincipalIssued->fetch_assoc();
    $total_principal_issued = $row['total_principal_issued'];
}

// Sum of all paid amounts
$sqlTotalPaid = "SELECT SUM(amount_paid) as total_paid_amount FROM payments";
$resTotalPaid = $conn->query($sqlTotalPaid);
$total_paid_amount = ($resTotalPaid) ? $resTotalPaid->fetch_assoc()['total_paid_amount'] : 0;

// Pending EMI amount (not yet paid)
$sqlPendingEMI = "SELECT SUM(total_emi) as pending_emi FROM emi_schedule WHERE status != 'Paid'";
$resPendingEMI = $conn->query($sqlPendingEMI);
$pending_emi = ($resPendingEMI) ? $resPendingEMI->fetch_assoc()['pending_emi'] : 0;




$sqlnewPayments = "
    SELECT l.id AS loan_id, e.id AS emi_id, p.payment_date, p.amount_paid 
    FROM payments p 
    JOIN emi_schedule e ON p.emi_id = e.id
    JOIN loans l ON e.loan_id = l.id
    ORDER BY p.payment_date DESC 
    IMLIT 5
";
$newPayments = $conn->query($sqlnewPayments);  
$recentPayments = [];

if ($newPayments) {
    // Loop through each result row
    while ($row = $newPayments->fetch_assoc()) {
        // Add each full row into the array
        $recentPayments[] = $row;
    }
}

// Upcoming or overdue EMIs (next 5)
$sqlUpcomingEMIs = "SELECT l.id AS loan_id, e.id AS emi_id, e.due_date, e.status 
                    FROM emi_schedule e
                    JOIN loans l ON e.loan_id = l.id
                    WHERE e.status != 'Paid'
                    ORDER BY e.due_date ASC LIMIT 5";
$resUpcomingEMIs = $conn->query($sqlUpcomingEMIs);
$upcomingEMIs = []; 

if ($resUpcomingEMIs) {
    while ($row = $resUpcomingEMIs->fetch_assoc()) {
        $upcomingEMIs[] = $row; // Add to upcomingEMIs array
    }
}

// Prepare loan status chart for dashboard
$sqlLoanStatus = "SELECT status, COUNT(*) as count FROM loans GROUP BY status";
$resLoanStatus = $conn->query($sqlLoanStatus);

$loanStatusLabels = [];     // e.g. Approved, Pending, etc.
$loanStatusData = [];       // Count per status
$loanStatusColors = [       // Display colors
    'Approved' => '#1cc88a',
    'Pending' => '#f6c23e',
    'Rejected' => '#e74a3b',
    'Closed' => '#858796'
];

$loanStatusBgColors = [];

if ($resLoanStatus) {
    while ($row = $resLoanStatus->fetch_assoc()) {
        $loanStatusLabels[] = $row['status'];
        $loanStatusData[] = (int)$row['count'];
        $loanStatusBgColors[] = $loanStatusColors[$row['status']] ?? '#333333'; // Use default if unknown status
    }
}

// Sum of monthly payments for chart
$sqlMonthlyPayments = "SELECT MONTH(payment_date) AS month, SUM(amount_paid) AS total_paid
                       FROM payments
                       WHERE YEAR(payment_date) = YEAR(CURDATE())
                       GROUP BY MONTH(payment_date)";
$resMonthlyPayments = $conn->query($sqlMonthlyPayments);

// Create array of 12 months (Jan to Dec)
$monthlyPaymentsData = array_fill(1, 12, 0);

if ($resMonthlyPayments) {
    while ($row = $resMonthlyPayments->fetch_assoc()) {
        $monthlyPaymentsData[(int)$row['month']] = (float)$row['total_paid'];
    }
}

// Close the database connection
$conn->close();
?>
