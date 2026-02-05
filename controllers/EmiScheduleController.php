<?php

include('database/database.php');

// Prepare customer list for dropdown
$customerList = [];
$customerQuery = $conn->query("SELECT id, full_name FROM customers ORDER BY full_name ASC");
if ($customerQuery && $customerQuery->num_rows > 0) {
    while ($row = $customerQuery->fetch_assoc()) {
        $customerList[] = $row;
    }
}

// Get selected customer ID from URL (GET parameter)
$selectedCustomerId = isset($_GET['customer_id']) ? intval($_GET['customer_id']) : null; //inval is use for convert string to integer

// Initialize arrays for loans and emi schedules
$loans = [];
$emiSchedules = [];

// If a customer is selected, load their loans and EMI schedules
if ($selectedCustomerId) {
    // . Get loans for selected customer
    $loanStmt = $conn->prepare("SELECT * FROM loans WHERE customer_id = ?");
    $loanStmt->bind_param("i", $selectedCustomerId);
    $loanStmt->execute();
    $loanResult = $loanStmt->get_result(); //get_result is used to get the result of the query

    while ($loan = $loanResult->fetch_assoc()) { 
        $loans[] = $loan;
    }
    $loanStmt->close();

    // . For each loan, get EMI schedules
    foreach ($loans as $loan) {
        $loanId = $loan['id'];
        $emiStmt = $conn->prepare("SELECT * FROM emi_schedule WHERE loan_id = ? ORDER BY emi_number ASC");
        $emiStmt->bind_param("i", $loanId);
        $emiStmt->execute();
        $emiResult = $emiStmt->get_result();

        $emiSchedules[$loanId] = [];
        while ($emi = $emiResult->fetch_assoc()) {
            $emiSchedules[$loanId][] = $emi;
        }
        $emiStmt->close();
    }
}

// Load payment history for the selected customer
$payments = [];
if ($selectedCustomerId) {
    $sql = "
        SELECT 
    p.payment_date,
    p.amount_paid,
    p.payment_method,
    p.remarks
FROM payments p
JOIN loans l ON p.loan_id = l.id
WHERE l.customer_id = ?
ORDER BY p.payment_date DESC;
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $selectedCustomerId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $payments[] = $row;
    }
    $stmt->close();
}
?>