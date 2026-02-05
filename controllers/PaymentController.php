
<?php

include 'database/database.php';

// Load all loans
$loanList = $conn->query("SELECT id, principal_amount FROM loans")->fetch_all(MYSQLI_ASSOC);

//  message
$message = '';



$editPayment = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM payments WHERE id = $editId");
    $editPayment = $result->fetch_assoc();
}

if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']); // បម្លែង ID ទៅជាចំនួនគត់  intval() គឺជាមុខងារ (function) មួយក្នុងភាសា PHP ដែលប្រើសម្រាប់ បម្លែងតម្លៃ (value) មួយទៅជា integer (ចំនួនគត់)។
    if ($conn->query("DELETE FROM payments WHERE id = $deleteId")) {
        $message = " Deleted payment ID $deleteId.";
    } else {
        $message = " Failed to delete payment.";
    }
}

// . Handle form submission
if (isset($_POST['submit'])) {
    $conn->begin_transaction(); //  start transaction

    try {
        $id = $_POST['id'] ?? null;
        $loan_id = intval($_POST['loan_id']);
        $emi_id = !empty($_POST['emi_id']) ? intval($_POST['emi_id']) : null; // intval is used to convert string to integer
        $payment_date = $_POST['payment_date'];
        $amount_paid = floatval($_POST['amount_paid']);
        //real_escape_string()  ដើម្បីបំលែង string  មុនពេលបញ្ចូលទៅក្នុង SQL ដើម្បី ការពារ SQL Injection។
        $payment_method = $conn->real_escape_string($_POST['payment_method']);
        $remarks = $conn->real_escape_string($_POST['remarks']);

        // Validate EMI 
        //prepare is used to prepare a statement for execution
        $validate = $conn->prepare("SELECT id FROM emi_schedule WHERE id = ? AND loan_id = ?");
        $validate->bind_param("ii", $emi_id, $loan_id);
        $validate->execute();
        $result = $validate->get_result();

        if ($result->num_rows === 0) {
            $message = " Invalid EMI ID for selected Loan.";
            $conn->rollback(); //  បញ្ចប់ដោយ rollback
        } else {
            if ($id) {
                // Update
                $sql = "UPDATE payments SET loan_id = ?, emi_id = ?, payment_date = ?, amount_paid = ?, payment_method = ?, remarks = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iisdssi", $loan_id, $emi_id, $payment_date, $amount_paid, $payment_method, $remarks, $id);
            } else {
                // Insert
                $sql = "INSERT INTO payments (loan_id, emi_id, payment_date, amount_paid, payment_method, remarks) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iisdss", $loan_id, $emi_id, $payment_date, $amount_paid, $payment_method, $remarks);
            }

            if ($stmt->execute()) {
                $conn->commit(); //  បញ្ចប់ដោយ commit
                $message = "✔️ Operation successful.";
            } else {
                $conn->rollback(); //  end transaction rollback when not execute 
                $message = " Operation failed: " . $stmt->error;
            }
        }
    } catch (Exception $e) {
        $conn->rollback(); //  
        $message = " Error occurred: " . $e->getMessage();
    }
}




//  Load payments list
$payments = [];
$result = $conn->query("SELECT * FROM payments ORDER BY id DESC");
if ($result) {
    $payments = $result->fetch_all(MYSQLI_ASSOC);
}



$emiList = [];

if (isset($_POST['loan_id'])) {
    $loan_id = intval($_POST['loan_id']);
    $stmt = $conn->prepare("SELECT id, emi_number FROM emi_schedule WHERE loan_id = ?");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $emiList[] = $row;
    }
}



//  get emi_schedule all and store map [id => emi_number]
$emiMap = [];
$result = $conn->query("SELECT id, emi_number FROM emi_schedule");
while ($row = $result->fetch_assoc()) {
    $emiMap[$row['id']] = $row['emi_number'];
}

// header('Content-Type: application/json');
// echo json_encode($emis);
