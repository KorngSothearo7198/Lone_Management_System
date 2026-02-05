<?php
$mysqli = new mysqli("localhost", "root", "", "your_database");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

// Add Loan Type
if (isset($_POST['addLoanType'])) {
    $name = $_POST['loan_type_name'];
    $rate = $_POST['interest_rate'];
    $stmt = $mysqli->prepare("INSERT INTO loan_types (name, interest_rate) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $rate);
    $stmt->execute();
    $stmt->close();
}

// Add Loan Application
if (isset($_POST['addLoanApp'])) {
    $cust_id = $_POST['customer_id'];
    $loan_type_id = $_POST['loan_type_id'];
    $amount = $_POST['amount'];
    $duration = $_POST['duration_months'];

    $stmt = $mysqli->prepare("INSERT INTO loan_applications (customer_id, loan_type_id, amount, duration_months) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iidi", $cust_id, $loan_type_id, $amount, $duration);
    $stmt->execute();
    $stmt->close();
}

// Fetch Data
$loanTypes = $mysqli->query("SELECT * FROM loan_types");
$customers = $mysqli->query("SELECT * FROM customers");
$loans = $mysqli->query("SELECT la.*, c.name AS customer_name, lt.name AS loan_type_name 
                         FROM loan_applications la 
                         JOIN customers c ON la.customer_id = c.id 
                         JOIN loan_types lt ON la.loan_type_id = lt.id
                         ORDER BY la.created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Page</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f8f9fa; }
        h2 { margin-top: 40px; }
        form { background: #fff; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; }
        input, select { padding: 5px; margin: 5px 0; width: 100%; }
        button { padding: 10px 20px; margin-top: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        th { background: #007bff; color: white; }
    </style>
</head>
<body>

<h2>Add Loan Type</h2>
<form method="post">
    <label>Loan Type Name</label>
    <input type="text" name="loan_type_name" required>
    <label>Interest Rate (%)</label>
    <input type="number" name="interest_rate" step="0.01" required>
    <button type="submit" name="addLoanType">Add Loan Type</button>
</form>

<h2>Add Loan Application</h2>
<form method="post">
    <label>Customer</label>
    <select name="customer_id" required>
        <option value="">Select</option>
        <?php while ($c = $customers->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endwhile; ?>
    </select>

    <label>Loan Type</label>
    <select name="loan_type_id" required>
        <option value="">Select</option>
        <?php foreach ($loanTypes as $lt): ?>
            <option value="<?= $lt['id'] ?>"><?= htmlspecialchars($lt['name']) ?> (<?= $lt['interest_rate'] ?>%)</option>
        <?php endforeach; ?>
    </select>

    <label>Amount ($)</label>
    <input type="number" name="amount" step="0.01" required>

    <label>Duration (months)</label>
    <input type="number" name="duration_months" required>

    <button type="submit" name="addLoanApp">Add Loan Application</button>
</form>

<h2>Loan Applications</h2>
<table>
    <tr>
        <th>#</th>
        <th>Customer</th>
        <th>Loan Type</th>
        <th>Amount</th>
        <th>Duration</th>
        <th>Status</th>
        <th>Created At</th>
    </tr>
    <?php $i = 1; while ($row = $loans->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['loan_type_name']) ?></td>
            <td>$<?= number_format($row['amount'], 2) ?></td>
            <td><?= $row['duration_months'] ?> months</td>
            <td><?= ucfirst($row['status']) ?></td>
            <td><?= $row['created_at'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
