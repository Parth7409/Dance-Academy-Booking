<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$activities = $_GET['activity'] ?? [];
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$query = "SELECT * FROM leads WHERE 1=1";
$params = [];

if (!empty($activities)) {
    $placeholders = implode(',', array_fill(0, count($activities), '?'));
    $query .= " AND activity REGEXP ?";
    $params[] = implode('|', $activities);
}
if ($start_date) {
    $query .= " AND admission_date >= ?";
    $params[] = $start_date;
}
if ($end_date) {
    $query .= " AND admission_date <= ?";
    $params[] = $end_date;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$leads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filter Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content p-3 p-md-4">
        <h2 class="mb-4"><i class="fas fa-filter me-2"></i>Filter Data</h2>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 filter-form">
                    <div class="col-12 col-md-4">
                        <label class="form-label"><i class="fas fa-list-ul me-2"></i>Activities</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="activity[]" value="Dance" id="dance" <?= in_array('Dance', $activities) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="dance">Dance</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="activity[]" value="Music" id="music" <?= in_array('Music', $activities) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="music">Music</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="activity[]" value="Art" id="art" <?= in_array('Art', $activities) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="art">Art</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="start_date" class="form-label"><i class="fas fa-calendar-day me-2"></i>Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="end_date" class="form-label"><i class="fas fa-calendar-day me-2"></i>End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 w-md-auto"><i class="fas fa-search me-2"></i>Filter</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Name</th>
                                <th><i class="fas fa-phone me-2"></i>Contact</th>
                                <th><i class="fas fa-calendar-alt me-2"></i>Admission Date</th>
                                <th><i class="fas fa-list-ul me-2"></i>Activities</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($leads)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No results found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($leads as $lead): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($lead['name']) ?></td>
                                        <td><?= htmlspecialchars($lead['contact']) ?></td>
                                        <td><?= htmlspecialchars($lead['admission_date']) ?></td>
                                        <td><?= htmlspecialchars($lead['activity']) ?></td>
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