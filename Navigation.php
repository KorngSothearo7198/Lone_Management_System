<?php
$page = $_GET['page'] ?? 'dashboard';
include('routes.php'); //

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Loan Management System - <?= htmlspecialchars($title ?? 'Page') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding-top: 20px;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: var(--light-color);
            margin-bottom: 5px;
            border-radius: 5px;
            padding: 10px 15px;
        }

        .sidebar .nav-link:hover {
            background-color: var(--primary-color);
        }

        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            font-weight: bold;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 280px;
            padding: 20px;
        }
    </style>
</head>
<body>

<?php



$noSidebarPages = ['login', 'register', 'publicpage'];

if (!in_array($page, $noSidebarPages)): ?>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="text-center mb-4">
                    <h3 class="text-durk">Loan Management bro </h3>
                    <!-- <p class="text-muted">Management System</p> -->
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'dashboard' ? 'active' : ' ' ?>" href="?page=dashboard">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'customers' ? 'active' : '' ?>" href="?page=customers">
                            <i class="fas fa-users"></i> Customers
                        </a>
                    </li>
                    <li class="nav-item">
                        
                        <a class="nav-link <?= $page === 'loans' ? 'active' : '' ?>" href="?page=loans">
                            <i class="fas fa-hand-holding-usd"></i> Loans
                        </a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link <?= $page === 'emlschedule' ? 'active' : '' ?>" href="?page=emlschedule">
                            <i class="fas fa-calendar-alt"></i> EMI Schedule
                        </a>
                    </li>

                    <!-- <li class="nav-item">
                        <a class="nav-link <?= $page === 'payments' ? 'active' : '' ?>" href="?page=payments">
                            <i class="fas fa-calendar-alt"></i> Payments
                        </a>
                    </li> -->

                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'insert_payment' ? 'active' : '' ?>" href="?page=insert_payment">
                            <i class="fas fa-calendar-alt"></i> Payments
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'reports' ? 'active' : '' ?>" href="?page=reports">
                            <i class="fas fa-chart-line"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'settings' ? 'active' : '' ?>" href="?page=settings">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content with Sidebar -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <?php
                // if (file_exists($content)) {
                //     include($content);
                // } else {
                //     // echo "<h2>Page not found.</h2>";
                // }
                ?>
            </main>
        </div>
    </div>

<?php else: ?>
    <!-- Main Content without Sidebar (e.g., login page, public page) -->
    <div class="container mt-5">
        <?php
        if (file_exists($content)) {
            include($content);
        } else {
            echo "<h2>Page not found.</h2>";
        }
        ?>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
