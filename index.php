<?php
require_once("connection.php");
require_once("classes/patient.php");

$patient = new Patient($conn);
$patients = [];
$error_message = "";

try {
    $patients = $patient->getAllPatients();
} catch (Exception $e) {
    $error_message = "Database Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Records</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .table-container {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(115, 32, 32, 0.68);
        }

        .custom-table thead {
            background-color: #fb5214;
            color: #9c1a13;
        }

        .custom-table th, 
        .custom-table td {
            padding-top: 1rem;
            padding-bottom: 1rem;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
            vertical-align: middle;
        }

        .custom-table tbody tr {
            background-color: #1ceb98;
            color: #a92727;
            transition: background-color 0.2s ease-in-out;
        }

        .custom-table tbody tr:hover {
            background-color: #880b0b;
        }

        .custom-table tbody tr:not(:last-child) {
            border-bottom: 2px solid #aa3333;
        }
    </style>
</head>
<body class="bg-light p-4">

<div class="container mt-4">

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger shadow-sm mb-4" role="alert">
            <strong>Notice:</strong> <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

  
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addPatients">
        + Add Patient
    </button>
    <?php include __DIR__ . "/modal/insertPatient.php"; ?>

    <div class="table-container">
        <table class="table table-borderless custom-table mb-0">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">First</th>
                    <th scope="col">Last</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Age</th>
                    <th scope="col">Email</th>
                    <th scope="col">Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($patients)): ?>
                    <?php foreach ($patients as $row): ?>
                        <tr>
                            <th scope="row"><?php echo htmlspecialchars($row->patients_id ?? $row->id ?? ''); ?></th>
                            <td><?php echo htmlspecialchars($row->first_name ?? $row->first ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row->last_name ?? $row->last ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row->gender ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row->age ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row->email ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row->user_address ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>