<?php
include 'database/database.php';
// require_once 'controllers/CustomerController.php';

$controller = new CustomerController($conn);

$action = $_GET['action'] ?? null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store(); // <-- this will call header() inside
}

if ($action === 'update' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $controller->update($id);
}

if ($action === 'delete' && $id) {
  $controller->delete($id);
}

$editCustomer = null;
if ($action === 'edit' && $id) {
  $editCustomer = $controller->createOrUpdateForm($id);
}

$customers = $controller->index();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LoanSys Pro - Customer Management</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />

</head>

<body>
  <div class="container-fluid" style="margin-left: 250px; width: calc(100% - 250px); padding: 20px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="page-header">
        <i class="fas fa-users me-2"></i> Customer Management
      </h1>
    </div>

    <div class="row">
      <!-- Form Column -->
      <div class="col-lg-5">
        <div class="card">
          <div class="card-header">
            <h5 class="m-0 font-weight-bold text-primary">
              <i class="fas fa-user-plus me-2"></i>
              <?php echo $editCustomer ? 'Edit Customer' : 'Register New Customer'; ?>
            </h5>
          </div>
          <div class="card-body">
            <form method="POST" action="Navigation.php?page=customers&action=<?php echo $editCustomer ? 'update&id=' . $editCustomer['id'] : 'store'; ?>">

              <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Enter full name" required
                  value="<?php echo $editCustomer['full_name'] ?? ''; ?>" />
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required
                  value="<?php echo $editCustomer['email'] ?? ''; ?>" />
              </div>

              <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required
                  value="<?php echo $editCustomer['phone'] ?? ''; ?>" />
              </div>

              <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Enter address" required><?php echo $editCustomer['address'] ?? ''; ?></textarea>
              </div>

              <div class="mb-3">
                <label for="national_id" class="form-label">National ID Type</label>
                <select name="national_id" class="form-select" required>
                  <option value="">Select ID Type</option>
                  <option value="passport" <?php if (($editCustomer['national_id'] ?? '') === 'passport') echo 'selected'; ?>>Passport</option>
                  <option value="nid" <?php if (($editCustomer['national_id'] ?? '') === 'nid') echo 'selected'; ?>>National ID</option>
                  <option value="driver_license" <?php if (($editCustomer['national_id'] ?? '') === 'driver_license') echo 'selected'; ?>>Driver License</option>
                  <option value="other" <?php if (($editCustomer['national_id'] ?? '') === 'other') echo 'selected'; ?>>Other</option>
                </select>
              </div>

              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>
                <?php echo $editCustomer ? 'Update Customer' : 'Register Customer'; ?>
              </button>

              <?php if ($editCustomer): ?>
                <a href="Navigation.php?page=customers" class="btn btn-secondary">
                  <i class="fas fa-times me-1"></i> Cancel
                </a>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>

      <!-- Table Column -->
      <div class="col-lg-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">
              <i class="fas fa-list me-2"></i> Customer List
            </h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead class="table-light">
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $customer): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($customer['id']); ?></td>
                        <td><?php echo htmlspecialchars($customer['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                        <td><?php echo htmlspecialchars($customer['address']); ?></td>
                        <td>
                          <div class="d-flex">
                            <a href="Navigation.php?page=customers&action=edit&id=<?php echo $customer['id']; ?>"
                              class="btn btn-sm btn-primary action-btn"
                              data-bs-toggle="tooltip" title="Edit">
                              <i class="fas fa-edit"></i>
                            </a>

                            <a href="Navigation.php?page=customers&action=delete&id=<?php echo $customer['id']; ?>"
                              class="btn btn-sm btn-danger action-btn"
                              onclick="return confirm('Are you sure you want to delete this customer?');"
                              data-bs-toggle="tooltip" title="Delete">
                              <i class="fas fa-trash"></i>
                            </a>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="5" class="text-center py-4 text-muted">No customers found</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Enable Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    });
  </script>
</body>

</html>