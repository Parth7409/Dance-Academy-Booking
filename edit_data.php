<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: edit_data.php?deleted=1');
    exit;
}

// Handle Edit (Form Submission)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $name = $_POST['name'] ?? '';
    $source_of_lead = $_POST['source_of_lead'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $admission_date = $_POST['admission_date'] ?? '';
    $fees = $_POST['fees'] ?? 0;
    $fees_submitted_date = $_POST['fees_submitted_date'] ?? '';
    $next_fee_date = $_POST['next_fee_date'] ?? '';
    $activity = isset($_POST['activity']) ? implode(',', $_POST['activity']) : '';

    $stmt = $pdo->prepare("UPDATE leads SET name = ?, source_of_lead = ?, contact = ?, admission_date = ?, fees = ?, fees_submitted_date = ?, next_fee_date = ?, activity = ? WHERE id = ?");
    $stmt->execute([$name, $source_of_lead, $contact, $admission_date, $fees, $fees_submitted_date, $next_fee_date, $activity, $id]);
    header('Location: edit_data.php?updated=1');
    exit;
}

// Fetch all leads
$stmt = $pdo->query("SELECT * FROM leads ORDER BY created_at DESC");
$leads = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch single lead for editing if requested
$edit_lead = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_lead = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content p-3 p-md-4">
        <h2 class="mb-4"><i class="fas fa-edit me-2"></i>Edit Data</h2>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Record updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Record deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Edit Form (Shown when editing) -->
        <?php if ($edit_lead): ?>
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user-edit me-2"></i>Edit Lead: <?= htmlspecialchars($edit_lead['name']) ?></h5>
                    <form method="POST" class="filter-form">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($edit_lead['id']) ?>">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Name</label>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($edit_lead['name']) ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label"><i class="fas fa-info-circle me-2"></i>Source of Lead</label>
                                <input type="text" class="form-control" name="source_of_lead" value="<?= htmlspecialchars($edit_lead['source_of_lead']) ?>">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label"><i class="fas fa-phone me-2"></i>Contact</label>
                                <input type="tel" class="form-control" name="contact" value="<?= htmlspecialchars($edit_lead['contact']) ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label"><i class="fas fa-calendar-alt me-2"></i>Admission Date</label>
                                <input type="date" class="form-control" name="admission_date" value="<?= htmlspecialchars($edit_lead['admission_date']) ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label"><i class="fas fa-money-bill-wave me-2"></i>Fees</label>
                                <input type="number" step="0.01" class="form-control" name="fees" value="<?= htmlspecialchars($edit_lead['fees']) ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label"><i class="fas fa-calendar-check me-2"></i>Fees Submitted Date</label>
                                <input type="date" class="form-control" name="fees_submitted_date" value="<?= htmlspecialchars($edit_lead['fees_submitted_date']) ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label"><i class="fas fa-calendar-day me-2"></i>Next Fee Date</label>
                                <input type="date" class="form-control" name="next_fee_date" value="<?= htmlspecialchars($edit_lead['next_fee_date']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label"><i class="fas fa-list-ul me-2"></i>Activity</label>
                                <?php $current_activities = explode(',', $edit_lead['activity']); ?>
                                <div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="activity[]" value="Dance" id="dance" <?= in_array('Dance', $current_activities) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="dance">Dance</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="activity[]" value="Music" id="music" <?= in_array('Music', $current_activities) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="music">Music</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="activity[]" value="Art" id="art" <?= in_array('Art', $current_activities) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="art">Art</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 w-md-auto"><i class="fas fa-save me-2"></i>Save Changes</button>
                                <a href="edit_data.php" class="btn btn-secondary w-100 w-md-auto mt-2 mt-md-0 ms-md-2"><i class="fas fa-arrow-left me-2"></i>Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Leads Table -->
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Name</th>
                                <th><i class="fas fa-phone me-2"></i>Contact</th>
                                <th><i class="fas fa-calendar-alt me-2"></i>Admission Date</th>
                                <th><i class="fas fa-money-bill-wave me-2"></i>Fees</th>
                                <th><i class="fas fa-calendar-day me-2"></i>Next Fee Date</th>
                                <th><i class="fas fa-list-ul me-2"></i>Activity</th>
                                <th><i class="fas fa-cog me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($leads)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No leads found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($leads as $lead): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($lead['name']) ?></td>
                                        <td><?= htmlspecialchars($lead['contact']) ?></td>
                                        <td><?= htmlspecialchars($lead['admission_date']) ?></td>
                                        <td><?= htmlspecialchars($lead['fees']) ?></td>
                                        <td><?= htmlspecialchars($lead['next_fee_date']) ?></td>
                                        <td><?= htmlspecialchars($lead['activity']) ?></td>
                                        <td>
                                            <a href="edit_data.php?edit=<?= htmlspecialchars($lead['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                            <a href="edit_data.php?delete=<?= htmlspecialchars($lead['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?');"><i class="fas fa-trash"></i> Delete</a>
                                        </td>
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