<!DOCTYPE html>
<html lang="en">

<head>
    <title>Loan EMI Payment Report</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- <link rel="stylesheet" href="style.css"> -->
</head>

<body>

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-file-invoice-dollar text-primary me-2"></i> Loan EMI Payment Report</h1>

            </div>

            <!-- Stats Cards Row -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card success h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="stat-title">Total Approved Loans</div>
                                    <div class="stat-number mb-0">
                                        <?= number_format($total_ApproLoans) ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle stat-icon text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Customer Loans Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="section-title"><i class="fas fa-users me-2"></i> Customer Loans</h3>

                    <div class="scrollable-table">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Loan ID</th>
                                    <th>Customer Name</th>
                                    <th>Loan Amount</th>
                                    <th>EMI</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Loop through grouped loans -->
                                <?php
                                // Convert associative $grouped to indexed array for while loop use
                                $arrindex = [];
                                foreach ($grouped as $loanId => $data) {
                                    $data['loanId'] = $loanId;
                                    $arrindex[] = $data;
                                }

                                // Get count and loop with while
                                $i = 0;
                                $len = count($arrindex);
                                while ($i < $len):
                                    $data = $arrindex[$i]; // Get loan data
                                    $loanId = htmlspecialchars($data['loanId']); // Get loan ID
                                    $name = htmlspecialchars($data['name']); // Get customer name
                                    // Check if total_emi exists in the first row, else default to 0
                                    if (isset($data['rows'][0]['total_emi'])) {
                                        $totalEmi = $data['rows'][0]['total_emi'];
                                    } else {
                                        $totalEmi = 0;
                                    }
                                    $totalAmount = $totalEmi * count($data['rows']);
                                ?>
                                    <tr>
                                        <td><?= $loanId ?></td>
                                        <td>
                                            <a href="#"
                                                class="text-decoration-none customer-link text-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modal<?= $loanId ?>">
                                                <?= $name ?>
                                            </a>
                                        </td>
                                        <td>$<?= number_format($totalAmount) ?></td>
                                        <td>$<?= number_format($totalEmi) ?></td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                endwhile;
                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Active Loans Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="section-title"><i class="fas fa-list-alt me-2"></i> Active Loans Report</h3>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Loan ID</th>
                                    <th>Customer Name</th>
                                    <th>Loan Type</th>
                                    <th>Principal Amount</th>
                                    <th>Interest Rate</th>
                                    <th>Term</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $resul_tactive_loans->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['loan_id'] ?></td>
                                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                                        <td><?= $row['loan_type'] ?></td>
                                        <td>$<?= number_format($row['principal_amount']) ?></td>
                                        <td><?= $row['interest_rate'] ?>%</td>
                                        <td><?= $row['term_months'] ?> months</td>
                                        <td><?= $row['start_date'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $row['status'] === 'Active' ? 'success' : 'warning' ?>">
                                                <?= $row['status'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Create modal for each loan to display detailed EMI/payment info -->
            <?php foreach ($grouped as $loanId => $data): ?>
                <div class="modal fade" id="modal<?= $loanId ?>" tabindex="-1" aria-labelledby="modalLabel<?= $loanId ?>" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-file-invoice me-2"></i>
                                    Loan ID <?= $loanId ?> — <?= htmlspecialchars($data['name']) ?> Payment History
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3 d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-action btn-primary" onclick="printTable('table<?= $loanId ?>')">
                                        <i class="fas fa-print me-1"></i> Print
                                    </button>


                                    <button class="btn btn-sm btn-action btn-success" onclick="exportToExcel('table<?= $loanId ?>', 'Loan_<?= $loanId ?>_Payments')">
                                        <i class="fas fa-file-excel me-1"></i> Export Excel
                                    </button>



                                    <button class="btn btn-sm btn-action btn-danger" onclick="exportToPDF('table<?= $loanId ?>', 'Loan_<?= $loanId ?>_Payments')">
                                        <i class="fas fa-file-pdf me-1"></i> Export PDF
                                    </button>


                                </div>

                                <div class="table-responsive">
                                    <table id="table<?= $loanId ?>" class="table table-hover">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>EMI #</th>
                                                <th>Due Date</th>
                                                <th>Total EMI</th>
                                                <!-- <th>Status</th> -->
                                                <!-- <th>Paid Date</th> -->
                                                <th>Payment Date</th>
                                                <th>Amount Paid</th>
                                                <th>Method</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['rows'] as $row): ?>
                                                <tr class="<?= $row['EMI_Status'] !== 'Paid' ? 'table-warning' : '' ?>">
                                                    <td><?= htmlspecialchars($row['emi_number']) ?></td>
                                                    <td><?= htmlspecialchars($row['due_date']) ?></td>
                                                    <td>$<?= number_format($row['total_emi'], 2) ?></td>

                                                    <!-- <td>
                                                        <span class="badge bg-<?= $row['EMI_Status'] !== 'Paid' ? 'warning' : 'success' ?>">
                                                            <?= htmlspecialchars($row['EMI_Status']) ?>
                                                        </span>
                                                    </td> -->
                                                    <!-- <td><?= htmlspecialchars($row['paid_date'] ?: '-') ?></td> -->

                                                    
                                                    <td><?= htmlspecialchars($row['payment_date'] ?: '-') ?></td>
                                                    <td><?= $row['amount_paid'] ? '$' . number_format($row['amount_paid'], 2) : '-' ?></td>
                                                    <td>
                                                        <?php if ($row['payment_method']): ?>
                                                            <span class="badge bg-info">
                                                                <?= htmlspecialchars($row['payment_method']) ?>
                                                            </span>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- JavaScript for Print and Export -->
    <script>
        function printTable(tableId) {
            let printContents = document.getElementById(tableId).outerHTML;
            let win = window.open('', '', 'height=600,width=900');
            win.document.write('<html><head><title>Print Table</title>');
            win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
            win.document.write('</head><body>');
            win.document.write(printContents);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }

        function exportToExcel(tableId, filename = '') {
            const table = document.getElementById(tableId);
            if (!table) {
                alert('Table not found: ' + tableId);
                return;
            }

            // Build clean HTML table string with just plain text
            let cleanTable = '<table border="1"><thead><tr>';

            // Headers (th)
            const headers = table.querySelectorAll('thead tr th');
            headers.forEach(th => {
                cleanTable += `<th>${th.textContent.trim()}</th>`;
            });
            cleanTable += '</tr></thead><tbody>';

            // Rows (td)
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(tr => {
                cleanTable += '<tr>';
                // For each cell, get only visible text (no HTML tags)
                const cells = tr.querySelectorAll('td');
                cells.forEach(td => {
                    // Remove badges and extra tags, just get textContent
                    cleanTable += `<td>${td.textContent.trim()}</td>`;
                });
                cleanTable += '</tr>';
            });
            cleanTable += '</tbody></table>';

            // Wrap clean table in full HTML with UTF-8 meta for Excel
            let html = `
    <html xmlns:o="urn:schemas-microsoft-com:office:office"
          xmlns:x="urn:schemas-microsoft-com:office:excel"
          xmlns="http://www.w3.org/TR/REC-html40">
    <head>
      <meta charset="UTF-8">
      <!--[if gte mso 9]>
      <xml>
        <x:ExcelWorkbook>
          <x:ExcelWorksheets>
            <x:ExcelWorksheet>
              <x:Name>${filename}</x:Name>
              <x:WorksheetOptions>
                <x:DisplayGridlines/>
              </x:WorksheetOptions>
            </x:ExcelWorksheet>
          </x:ExcelWorksheets>
        </x:ExcelWorkbook>
      </xml>
      <![endif]-->
    </head>
    <body>${cleanTable}</body>
    </html>`;

            const blob = new Blob([html], {
                type: 'application/vnd.ms-excel;charset=utf-8'
            });
            const url = URL.createObjectURL(blob);
            const downloadLink = document.createElement('a');
            downloadLink.href = url;
            downloadLink.download = filename ? filename + '.xls' : 'export.xls';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            URL.revokeObjectURL(url);
        }
    </script>

    <script>
        function exportToPDF(tableId, filename) {
            if (!window.jspdf) {
                alert('jsPDF is not loaded.');
                return;
            }
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('p', 'pt', 'a4');
            const element = document.getElementById(tableId);
            if (!element) {
                alert('Element not found: ' + tableId);
                return;
            }
            html2canvas(element, {
                scale: 2
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const imgProps = doc.getImageProperties(imgData);
                const pdfWidth = doc.internal.pageSize.getWidth();
                const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

                doc.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                doc.save(filename + ".pdf");
            });
        }
    </script>

    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>