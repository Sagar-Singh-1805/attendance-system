<?php
session_start();
include("../config/db.php");

$email = $_SESSION['email'];

// Get student data
$student = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM students WHERE email='$email'"));

$student_id = $student['id'];
$name = $student['name'];

// Attendance calculation
$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM attendance WHERE student_id='$student_id'"));

$present = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM attendance WHERE student_id='$student_id' AND status='Present'"));

$absent = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM attendance WHERE student_id='$student_id' AND status='Absent'"));

$percentage = $total > 0 ? ($present/$total)*100 : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#f5f7fb;
    font-family:'Segoe UI';
}

.sidebar {
    height:100vh;
    background:#343a40;
    color:white;
    padding:20px;
}

.sidebar h4 {
    text-align:center;
    margin-bottom:30px;
}

.sidebar a {
    display:block;
    color:white;
    padding:10px;
    text-decoration:none;
    border-radius:8px;
}

.sidebar a:hover {
    background:#495057;
}

.card {
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    text-align:center;
    padding:20px;
}

.topbar {
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}
</style>

</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar">
    <h4>Student Panel</h4>

    <a href="#"><i class="fa fa-user"></i> Dashboard</a>
    <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main -->
<div class="col-md-10 p-4">

<div class="topbar">
    <h3>Welcome, <?php echo $name; ?></h3>
</div>

<div class="row">

<div class="col-md-3">
    <div class="card">
        <h5>Total Classes</h5>
        <h2><?php echo $total; ?></h2>
    </div>
</div>

<div class="col-md-3">
    <div class="card">
        <h5>Present</h5>
        <h2><?php echo $present; ?></h2>
    </div>
</div>

<div class="col-md-3">
    <div class="card">
        <h5>Absent</h5>
        <h2><?php echo $absent; ?></h2>
    </div>
</div>

<div class="col-md-3">
    <div class="card">
        <h5>Percentage</h5>
        <h2><?php echo round($percentage,2); ?>%</h2>
    </div>
</div>

</div>

</div>
</div>
</div>

</body>
</html>