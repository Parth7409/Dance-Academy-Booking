<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("SELECT DATE_FORMAT(admission_date, '%Y-%m') AS month, COUNT(*) AS count 
                     FROM leads 
                     GROUP BY month 
                     ORDER BY month DESC");
$admissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content p-3 p-md-4">
        <h2 class="mb-4"><i class="fas fa-chart-line me-2"></i>Admissions Per Month</h2>
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th><i class="fas fa-calendar-alt me-2"></i>Month</th>
                                <th><i class="fas fa-users me-2"></i>Admissions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admissions as $row): ?>
                                <tr>
                                    <td><?= $row['month'] ?></td>
                                    <td><?= $row['count'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>