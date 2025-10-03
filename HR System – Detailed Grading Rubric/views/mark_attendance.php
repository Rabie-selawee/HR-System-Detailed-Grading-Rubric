<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$employees = $conn->query("SELECT * FROM employees ORDER BY name");
?>

<h2>Mark Daily Attendance</h2>
<form action="../controllers/mark_attendance.php" method="POST">
<table border="1" cellpadding="5">
<tr>
    <th>Employee</th>
    <th>Present</th>
    <th>Absent</th>
</tr>
<?php while($emp = $employees->fetch_assoc()){ ?>
<tr>
    <td><?php echo $emp['name']; ?></td>
    <td><input type="radio" name="status[<?php echo $emp['id']; ?>]" value="Present" required></td>
    <td><input type="radio" name="status[<?php echo $emp['id']; ?>]" value="Absent"></td>
</tr>
<?php } ?>
</table>
<button type="submit">Save Attendance</button>
</form>
