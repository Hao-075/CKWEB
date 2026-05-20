<?php
session_start();

if (!isset($_SESSION['username']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'librarian')) {
    die("Bạn không có quyền xem log!");
}

$logFile = __DIR__ . '/logs/borrow_log.txt';
$logs = file_exists($logFile) ? file($logFile) : [];
$logs = array_reverse($logs);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhật ký mượn trả sách</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f7f6;">
<div class="container py-4">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="text-primary fw-bold mb-3">Nhật ký mượn trả sách</h3>

            <a href="indexlibrarian.php?tab=requests" class="btn btn-outline-secondary btn-sm mb-3">
                Quay lại
            </a>
            <a href="view_logs.php" class="nav-link">
    <i class="bi bi-clock-history me-2"></i> Nhật ký mượn trả
</a>
            <?php if(empty($logs)): ?>
                <div class="alert alert-info">Chưa có log nào.</div>
            <?php else: ?>
                <pre style="background:#111827;color:#d1fae5;padding:20px;border-radius:10px;max-height:650px;overflow:auto;"><?php
                    echo htmlspecialchars(implode("", $logs));
                ?></pre>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>