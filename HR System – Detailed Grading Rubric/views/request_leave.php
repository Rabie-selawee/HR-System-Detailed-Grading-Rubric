<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

session_start();
$employee_id = $_SESSION['user_id']; 
?>

<h2>Request Leave</h2>
<form action="../controllers/request_leave.php" method="POST">
    <label>Leave Date:</label>
    <input type="date" name="leave_date" required><br>

    <label>Reason:</label>
    <input type="text" name="reason" required><br>

    <button type="submit">Submit Leave Request</button>
</form>
<a href="dashboard.php">Back to Dashboard</a>
