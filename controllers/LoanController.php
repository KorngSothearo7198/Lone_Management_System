<?php
include 'database/database.php';


// lone type create 

// isset use for check if a variable is set

if (isset($_POST['add_loan_type'])) {
    $name = $_POST['loan_type_name'];
    $interestType = $_POST['interest_type'];
    $interestRate = $_POST['interest_rate'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO loan_types (name, interest_type, interest_rate, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $interestType, $interestRate, $description);

    if ($stmt->execute()) {
        echo "<script>alert('Loan type added successfully.');</script>";
    } else {
        echo "<script>alert('Failed to add loan type.');</script>";
    }

    $stmt->close();
    header("Location: Navigation.php?page=loans");
    exit;
}

// create loan function bro
function generateEmiSchedule($conn, $loan_id, $principal, $annual_interest_rate, $term_months, $start_date) {
    $r = $annual_interest_rate / 12 / 100;

    if ($r == 0) {
        $emi = $principal / $term_months;
    } else {
        $emi = $principal * $r * pow(1 + $r, $term_months) / (pow(1 + $r, $term_months) - 1);
    }
    $emi = round($emi, 2);

    $remaining_principal = $principal;
    $due_date = new DateTime($start_date);

    for ($i = 1; $i <= $term_months; $i++) {
        $interest_component = round($remaining_principal * $r, 2);
        $principal_component = round($emi - $interest_component, 2);

        if ($i == $term_months) {
            $principal_component = $remaining_principal;
            $emi = $principal_component + $interest_component;
        }

        $stmt = $conn->prepare("INSERT INTO emi_schedule (loan_id, emi_number, due_date, principal_component, interest_component, total_emi) VALUES (?, ?, ?, ?, ?, ?)");
        $due_date_str = $due_date->format('Y-m-d');
        $stmt->bind_param("iissdd", $loan_id, $i, $due_date_str, $principal_component, $interest_component, $emi);
        $stmt->execute();
        $stmt->close();

        $remaining_principal -= $principal_component;
        $due_date->modify('+1 month');
    }
}


// create lone with customer 
if (isset($_POST['create_loan_bro'])) {
    // sanitize/validate inputs here as needed

    $customer_id = $_POST['customer_id'];
    $loan_type_id = $_POST['loan_type_id'];
    $principal_amount = $_POST['amount'];
    $interest_rate = $_POST['interest_rate'];
    $term_months = $_POST['term_months'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];

    // Optional: begin transaction
    $conn->begin_transaction();  //begin_transaction is used to start a transaction

    $stmt = $conn->prepare("INSERT INTO loans 
        (customer_id, loan_type_id, principal_amount, interest_rate, term_months, start_date, end_date, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiddisss", $customer_id, $loan_type_id, $principal_amount, $interest_rate, $term_months, $start_date, $end_date, $status);

    if ($stmt->execute()) {
        $loan_id = $conn->insert_id;
        $stmt->close();

        //function for emi payments
        generateEmiSchedule($conn, $loan_id, $principal_amount, $interest_rate, $term_months, $start_date);

        // Commit if all good
        $conn->commit();

        header("Location: Navigation.php?page=loans");
        exit;
    } else {
        // Rollback on error
        $conn->rollback();

        echo "Error: " . $stmt->error;
    }
}




// Delete loan
if (isset($_GET['delete'])) {
    $loan_id = intval($_GET['delete']);
    $conn->query("DELETE FROM loans WHERE id = $loan_id");
    header("Location: Navigation.php?page=loans");
    exit;
}

// Show form or logic to update loan when action=update and id set
if (isset($_GET['action']) && $_GET['action'] === 'update' && isset($_GET['id'])) {
    $loan_id = intval($_GET['id']);


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Sanitize and validate inputs as you do for create loan
        $customer_id = $_POST['customer_id'];
        $loan_type_id = $_POST['loan_type_id'];
        $principal_amount = $_POST['amount'];
        $interest_rate = $_POST['interest_rate'];
        $term_months = $_POST['term_months'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $status = $_POST['status'];
        
        $stmt = $conn->prepare("UPDATE loans SET customer_id=?, loan_type_id=?, principal_amount=?, interest_rate=?, term_months=?, start_date=?, end_date=?, status=? WHERE id=?");
        $stmt->bind_param("iiddisssi", $customer_id, $loan_type_id, $principal_amount, $interest_rate, $term_months, $start_date, $end_date, $status, $loan_id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: Navigation.php?page=loans");
            exit;
        } else {
            echo "Error updating loan: " . $stmt->error;
        }
    } else {
        // Display update form here with loan data fetched from DB
        $result = $conn->query("SELECT * FROM loans WHERE id = $loan_id");
        $loan = $result->fetch_assoc();
        // Render form with $loan prefilled values
    }
}




// Get loan types for dropdown
$loan_types = []; 
$result = $conn->query("SELECT * FROM loan_types");
while ($row = $result->fetch_assoc()) {
    $loan_types[] = $row;
}



// //customer select 
$customerList = [];
$result = $conn->query("SELECT * FROM customers");
while ($row = $result->fetch_assoc()) {
    $customerList[] = $row;
}




// Fetch customers: id => full_name in table 
$customerMap = [];
$result = $conn->query("SELECT id, full_name FROM customers");
while ($row = $result->fetch_assoc()) {
    $customerMap[$row['id']] = $row['full_name'];
}

// Fetch loan types: id => name in table 
$loanTypeMap = [];
$result = $conn->query("SELECT id, name FROM loan_types");
while ($row = $result->fetch_assoc()) {
    $loanTypeMap[$row['id']] = $row['name'];

}



// Delete loan
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM loans WHERE id=" . intval($_GET['delete']));
    header("Location: Navigation.php?page=loans");
    // Location: Navigation.php?page=customers
    exit;
}

if (isset($_GET['Update'])) {
    $conn->query("UPDATE FROM loans WHERE id=" . intval($_GET['update']));
    header("Location: Navigation.php?page=loans");
    exit;
}


// Get all loans
// $loans = $conn->query("SELECT * FROM loans")->fetch_all(MYSQLI_ASSOC);

// select lone with customer and loan type
$loans = $conn->query("
    SELECT l.*, c.full_name AS customer_name, lt.name AS loan_type_name
    FROM loans l
    JOIN customers c ON l.customer_id = c.id
    JOIN loan_types lt ON l.loan_type_id = lt.id
")->fetch_all(MYSQLI_ASSOC);
?>