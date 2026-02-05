<?php
// Connect to database
include('database/database.php');

// 1. Prepare SQL query to get all needed data
//    We join emi_schedule, loans, customers, and payments tables to get all info
$sql = "
SELECT 
    l.id AS LoanID,
    c.full_name AS CustomerName,
    e.emi_number,
    e.due_date,
    e.total_emi,
    e.status AS EMI_Status,
    e.paid_date,
    p.payment_date,
    p.amount_paid,
    p.payment_method
FROM emi_schedule e
JOIN loans l ON l.id = e.loan_id
JOIN customers c ON l.customer_id = c.id
LEFT JOIN payments p ON e.id = p.emi_id AND e.loan_id = p.loan_id
ORDER BY l.id, e.emi_number
";

// 2. Execute the query
$result = $conn->query($sql);

// 3. Group results by Loan ID so we can display by loan with customer name once
$grouped = [];
while ($row = $result->fetch_assoc()) {
    $loanId = $row['LoanID'];

    // Store customer name per loan
    $grouped[$loanId]['name'] = $row['CustomerName'];

    // Store all EMI/payment rows under each loan
    $grouped[$loanId]['rows'][] = $row;
}






$sqlactive_loans = "
SELECT 
    l.id AS loan_id,
    c.full_name,
    lt.name AS loan_type,
    l.principal_amount,
    l.interest_rate,
    l.term_months,
    l.start_date,
    l.status
FROM loans l
JOIN customers c ON l.customer_id = c.id
JOIN loan_types lt ON l.loan_type_id = lt.id
WHERE l.status = 'Approved'
";
// this card
$resul_tactive_loans = $conn->query($sqlactive_loans);


$sqlApproLoans = "SELECT COUNT(*) as total_approved_loans FROM loans WHERE status = 'Approved'";
//  database
$resApproLoans = $conn->query($sqlApproLoans);
// កំណត់ចំនួនឥណទានអនុម័ត
$total_ApproLoans = 0; // ដាក់តម្លៃដើម 0
if ($resApproLoans) {
    $row = $resApproLoans->fetch_assoc();
    $total_ApproLoans = $row['total_approved_loans'];
    
}
