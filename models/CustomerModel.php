<?php
class CustomerModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }
// prepare 
    public function insertCustomer($full_name, $email, $phone, $address, $national_id) {
        $stmt = $this->conn->prepare("INSERT INTO customers (full_name, email, phone, address, national_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $full_name, $email, $phone, $address, $national_id);
        return $stmt->execute();
    }

    public function getAllCustomers() {
        $result = $this->conn->query("SELECT * FROM customers ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getCustomerById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateCustomer($id, $full_name, $email, $phone, $address, $national_id) {
        $stmt = $this->conn->prepare("UPDATE customers SET full_name=?, email=?, phone=?, address=?, national_id=? WHERE id=?");
        $stmt->bind_param("sssssi", $full_name, $email, $phone, $address, $national_id, $id);
        return $stmt->execute();
    }

    public function deleteCustomer($id) {
        $stmt = $this->conn->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
