<?php

include 'Database/database.php';


$page = $_GET['page'] ?? 'dashboard';  

$action = $_GET['action'] ?? null;


// Routing logic
switch ($page) {
    case 'dashboard':
        // $title = "dashboard";
        // $content = "<h2>Welcome to Dashboard</h2>";
        include 'controllers/DashboardController.php';
        include 'views/dashboard.php';
        break;

    case 'customers':
        $title = "Customers";
        include 'controllers/CustomerController.php';
        include 'views/customers.php';
        break;


    case 'loans':
        $title = "Loans";
        include 'controllers/LoanController.php';
        include('views/Loands/loans.php');
        break;
    
        
    case 'insert_payment':
        $title = "insert_payment";
        include 'controllers/PaymentController.php';
        include('views/insert_payment.php');
        break;
    

        
    case 'emlschedule':
        $title = "Schedule";
        include 'controllers/EmiScheduleController.php';
        include 'views/emlschedule.php';
        break;

    case 'reports':
        $title = "Reports";
        include 'controllers/ReportController.php';
        include 'views/reports.php';
        break;

    case 'settings':
        $title = "Settings";
        include 'views/settings.php';
        break;

    default:
        $title = "404 Not Found";
        // include
        echo "<h2>Page not found</h2>";
        break;
}

// include 'includes/footer.php';
