<?php
require_once __DIR__ . '/config.php';

// Validate ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$return = isset($_GET['return']) ? $_GET['return'] : 'records';

if ($id <= 0) {
    $target = $return === 'admin' ? 'admin.php' : 'records.php';
    header("Location: {$target}?deleted=0&error=invalid_id");
    exit;
}

// Delete using prepared statement
$stmt = mysqli_prepare($conn, "DELETE FROM medical_forms WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    $ok = false;
}

$target = $return === 'admin' ? 'admin.php' : 'records.php';
if ($ok) {
    header("Location: {$target}?deleted=1");
} else {
    header("Location: {$target}?deleted=0&error=db_error");
}
exit;
?>