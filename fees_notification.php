<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$two_days_later = date('Y-m-d', strtotime('+2 days'));
$stmt = $pdo->prepare("SELECT * FROM leads WHERE next_fee_date = ?");
$stmt->execute([$two_days_later]);
$due_leads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Notification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content p-3 p-md-4">
        <h2 class="mb-4"><i class="fas fa-bell me-2"></i>Fees Due in 2 Days (<?= htmlspecialchars($two_days_later) ?>)</h2>
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Name</th>
                                <th><i class="fas fa-phone me-2"></i>Contact</th>
                                <th><i class="fas fa-calendar-day me-2"></i>Next Fee Date</th>
                                <th><i class="fas fa-money-bill-wave me-2"></i>Fees</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($due_leads)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No fees due on <?= htmlspecialchars($two_days_later) ?>.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($due_leads as $lead): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($lead['name']) ?></td>
                                        <td><?= htmlspecialchars($lead['contact']) ?></td>
                                        <td><?= htmlspecialchars($lead['next_fee_date']) ?></td>
                                        <td><?= htmlspecialchars($lead['fees']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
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