<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$totalEmployees = $conn->query("SELECT COUNT(*) as total FROM employees")->fetch_assoc()['total'];
$totalDepartments = $conn->query("SELECT COUNT(*) as total FROM departments")->fetch_assoc()['total'];
$pendingLeaves = $conn->query("SELECT COUNT(*) as total FROM leaves WHERE status='pending'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>HR Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        header {
            background: #2c3e50;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h2 {
            margin: 10px 0;
            font-size: 2em;
            color: #3498db;
        }
        .card p {
            margin: 0;
            font-size: 1.1em;
            color: #555;
        }
        .links {
            margin: 20px;
            text-align: center;
        }
        .links a {
            display: inline-block;
            margin: 10px;
            padding: 12px 25px;
            background: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        .links a:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<header>
    <h1>HR System Dashboard</h1>
</header>

<div class="container">
    <div class="card">
        <p>Total Employees</p>
        <h2><?php echo $totalEmployees; ?></h2>
    </div>
    <div class="card">
        <p>Total Departments</p>
        <h2><?php echo $totalDepartments; ?></h2>
    </div>
    <div class="card">
        <p>Pending Leaves</p>
        <h2><?php echo $pendingLeaves; ?></h2>
    </div>
</div>
<div class="links">   
    <a href="view_employees.php">Employees    </a>
    <a href="view_departments.php">Departments</a>
    <a href="view_attendance.php">Attendance</a>
    <a href="view_leave_requests.php">Leaves</a>
    <a href="view_payslip.php">Payslips</a>
<br>
     <a href="add_employee.php"> Add Employees </a>
    <a href="monthly_attendance_report.php"> amonthly_attendance_report </a>
     <a href="add_department.php"> Add Departments </a>
        <a href="employees_by_department.php">Depemployees_by_department</a>
     <a href="mark_attendance.php"> mark_attendance </a>
    <a href="request_leave.php">request_leave</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
