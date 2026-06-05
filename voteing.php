<?php
session_start();
include('connect.php');

if (!isset($_SESSION['id']) || $_SESSION['status'] == 1) {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['id'];
$group_id = $_POST['group_id'] ?? null;

if ($group_id) {
    // Increase vote count
    mysqli_query($con, "UPDATE user SET votes = votes + 1 WHERE id = '$group_id'");

    // Update user status to voted
    mysqli_query($con, "UPDATE user SET status = 1 WHERE id = '$user_id'");

    // Update session
    $_SESSION['data']['status'] = 1;

    // Reload groups with updated votes
    $resultGroup = mysqli_query($con, "SELECT username, votes, id FROM user WHERE standard = 'group'");
    if ($resultGroup) {
        $_SESSION['groups'] = mysqli_fetch_all($resultGroup, MYSQLI_ASSOC);
    }
}

header("Location: dashboard.php");
exit;
?>
