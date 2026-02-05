<?php

require_once __DIR__ . '/../models/CustomerModel.php';

class CustomerController {
    private $model;

    public function __construct($conn) {
        $this->model = new CustomerModel($conn);
    }

    public function index() {
        return $this->model->getAllCustomers();
    }

    public function store() {
        $full_name = $_POST['full_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $national_id = $_POST['national_id'] ?? '';
        $this->model->insertCustomer($full_name, $email, $phone, $address, $national_id);
        header("Location: Navigation.php?page=customers");
        exit;
    }

    public function update($id) {
        $full_name = $_POST['full_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $national_id = $_POST['national_id'] ?? '';

         // Log posted data
        error_log("New data - Name: $full_name, Email: $email");

        $this->model->updateCustomer($id, $full_name, $email, $phone, $address, $national_id);
        // header("Location: ?");
        header("Location: Navigation.php?page=customers");

        exit;
    }

    public function delete($id) {
        $this->model->deleteCustomer($id);
        // header("Location: ?");
        header("Location: Navigation.php?page=customers");
        exit;
    }

    public function createOrUpdateForm($id = null) {
        return $id ? $this->model->getCustomerById($id) : null;
    }
}
