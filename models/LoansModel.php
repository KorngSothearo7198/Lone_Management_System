<?php
class LoansModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAllLoans() {
        $result = $this->conn->query("SELECT * FROM loans");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertLoan($customer_id, $loan_type_id, $amount, $term) {
        $stmt = $this->conn->prepare("INSERT INTO loans (customer_id, loan_type_id, amount, term) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iidi", $customer_id, $loan_type_id, $amount, $term);
        return $stmt->execute();
    }

    public function deleteLoan($id) {
        $stmt = $this->conn->prepare("DELETE FROM loans WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getLoanById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM loans WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateLoan($id, $customer_id, $loan_type_id, $amount, $term) {
        $stmt = $this->conn->prepare("UPDATE loans SET customer_id=?, loan_type_id=?, amount=?, term=? WHERE id=?");
        $stmt->bind_param("iidii", $customer_id, $loan_type_id, $amount, $term, $id);
        return $stmt->execute();
    }
}
